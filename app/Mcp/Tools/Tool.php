<?php

namespace App\Mcp\Tools;

use App\Actions\Archivist\ApiAction;
use App\Actions\Archivist\WriteApiAction;
use App\Collections\ArchivistDtoCollection;
use App\Data\ArchivistDto;
use App\Exceptions\ArchivistApiException;
use App\Mcp\OAuthChallenge;
use App\Services\AuthContext;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\JsonSchema\Types\Type;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;
use Illuminate\Validation\ValidationException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool as BaseTool;
use ReflectionClass;
use ReflectionException;
use ReflectionMethod;
use ReflectionNamedType;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

abstract class Tool extends BaseTool
{
    abstract protected function action(): ApiAction;

    public function toArray(): array
    {
        if (request()->routeIs('mcp', 'well-known.mcp.server-card')) {
            $scopes = $this->action() instanceof WriteApiAction
                ? ['agent_read', 'agent_write']
                : ['agent_read'];

            $this->setMeta('securitySchemes', [['type' => 'oauth2', 'scopes' => $scopes]]);
        }

        return parent::toArray();
    }

    /**
     * Hide write tools from `tools/list` (and reject `tools/call`) when the
     * calling OAuth agent client lacks the `agent_write` scope. Read tools
     * and non-agent credentials (API keys, product OAuth) always pass — the
     * API remains the authoritative gate for those.
     *
     * Invoked by Laravel MCP's `Primitive::eligibleForRegistration()` via
     * `ServerContext::resolvePrimitives()`, so the same check filters both
     * the tool listing and the tool-call routing.
     */
    public function shouldRegister(AuthContext $authContext): bool
    {
        // The public card advertises capabilities and OAuth requirements before sign-in.
        if (request()->routeIs('well-known.mcp.server-card') || ! $this->action() instanceof WriteApiAction) {
            return true;
        }

        return $authContext->canWrite();
    }

    public function handle(Request $request): Response|ResponseFactory
    {
        try {
            $response = $this->action()->execute($request->all());
        } catch (ArchivistApiException $e) {
            if ($e->status === HttpResponse::HTTP_UNAUTHORIZED
                && filled(request()->bearerToken())
                && blank(request()->header('x-api-key'))) {
                return Response::make(Response::error(OAuthChallenge::RECONNECT_MESSAGE))
                    ->withMeta('mcp/www_authenticate', [OAuthChallenge::header(invalidToken: true)]);
            }

            return Response::error($e->getMessage());
        } catch (ValidationException $e) {
            return Response::error(json_encode($e->errors(), JSON_THROW_ON_ERROR));
        } catch (ConnectionException $e) {
            report($e);

            return Response::error($this->connectionErrorMessage($e));
        }

        return $this->formatResponse($response);
    }

    protected function formatResponse(ArchivistDto|LengthAwarePaginator $response): Response|ResponseFactory
    {
        if ($response instanceof LengthAwarePaginator) {
            $structured = Arr::except($response->toArray(), [
                'first_page_url',
                'last_page_url',
                'next_page_url',
                'prev_page_url',
                'links',
                'path',
            ]);
        } else {
            $structured = $response->toArray();
        }

        return Response::structured($structured);
    }

    /**
     * A timeout/connection failure is not an API error: for writes the API may
     * still have committed the change after the client gave up. Say so, so
     * the calling agent verifies instead of blindly retrying (which can
     * duplicate creates/appends). Previously these exceptions escaped the tool
     * and surfaced to clients as a generic JSON-RPC/502 error.
     */
    private function connectionErrorMessage(ConnectionException $e): string
    {
        $timedOut = str_contains($e->getMessage(), 'cURL error 28') || str_contains(strtolower($e->getMessage()), 'timed out');
        $what = $timedOut
            ? 'The MyArchivist API did not respond before the timeout.'
            : 'Could not reach the MyArchivist API.';

        if ($this->action() instanceof WriteApiAction) {
            return $what.' This write may still have been applied. Read the record back (or list the '
                .'collection) to check before retrying, otherwise a retry can duplicate the change.';
        }

        return $what.' This was a read, so it is safe to retry.';
    }

    /**
     * @return array<string, Type>
     */
    public function schema(JsonSchema $schema): array
    {
        return $this->action()->toJsonSchema();
    }

    /**
     * @return array<string, Type>
     *
     * @throws ReflectionException
     */
    public function outputSchema(JsonSchema $schema): array
    {
        $method = new ReflectionMethod($this->action(), 'map');
        $return = $method->getReturnType();

        if ($return instanceof ReflectionNamedType) {
            if ($return->getName() === ArchivistDtoCollection::class) {
                return [
                    'data' => $schema->array()->description("List of {$this->entityLabel()} records.")->required(),
                    'total' => $schema->integer()->description('Total number of matching records.'),
                    'page' => $schema->integer()->description('Current page number.'),
                    'size' => $schema->integer()->max(100)->description('Page size.'),
                    'pages' => $schema->integer()->description('Total number of pages.'),
                ];
            }

            if (is_subclass_of($return->getName(), ArchivistDto::class)) {
                $class = new ReflectionClass($return->getName());
                $instance = $class->newInstanceWithoutConstructor();

                return $instance->toJsonSchema();
            }
        }

        return [];
    }

    private function entityLabel(): string
    {
        return (string) Str::of(static::class)
            ->classBasename()
            ->beforeLast('Tool')
            ->whenStartsWith('Get', fn (Stringable $str) => $str->after('Get'))
            ->whenStartsWith('List', fn (Stringable $str) => $str->after('List'))
            ->headline()
            ->lower();
    }
}
