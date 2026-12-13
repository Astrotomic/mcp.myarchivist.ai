<?php

namespace App\Actions\Archivist\Maps;

use App\Actions\Archivist\ApiAction;
use App\Data\MapData;
use App\Exceptions\ArchivistApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\ValidatedInput;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

final readonly class GetLocationMap extends ApiAction
{
    private const PREVIEW_MAX_SIDE = 512;

    private const PREVIEW_MAX_BYTES = 1_100_000;

    private const PREVIEW_TIMEOUT_SECONDS = 15;

    private const MAX_MAP_CHOICES = 10;

    public static function rules(): array
    {
        return [
            'campaign_id' => ['required', 'string', 'max:80'],
            'location_id' => ['required', 'string', 'max:80'],
            'map_id' => ['nullable', 'string', 'max:80', 'regex:/\A[A-Za-z0-9_-]+\z/'],
        ];
    }

    protected function request(ValidatedInput $input): Response
    {
        if ($input->filled('map_id')) {
            return $this->client->get('/v1/maps/'.$input->string('map_id'));
        }

        return $this->client->get('/v1/maps', [
            ...$input->only(['campaign_id', 'location_id']),
            'size' => self::MAX_MAP_CHOICES,
        ]);
    }

    protected function interpretResponse(ValidatedInput $input, Response $response): MapData
    {
        $map = $input->filled('map_id')
            ? $response->fluent()->all()
            : $this->mapFromLocation($response);
        $id = $map['id'] ?? null;
        $requestedId = $input->string('map_id')->toString();

        if (! is_string($id) || ! preg_match('/\A[A-Za-z0-9_-]+\z/', $id)
            || ($requestedId !== '' && $requestedId !== $id)
            || ($map['campaign_id'] ?? null) !== $input->string('campaign_id')->toString()
            || ($map['location_id'] ?? null) !== $input->string('location_id')->toString()) {
            throw ValidationException::withMessages(['map_id' => 'No matching map was found at that campaign and location.']);
        }

        $path = '/v1/maps/'.$id.'/image';
        $options = ['visibility' => 'gm', 'fog' => 'true'];
        $map['image_path'] = $path.'?'.http_build_query($options);

        try {
            $preview = $this->client->get($path, [...$options, 'max_side' => self::PREVIEW_MAX_SIDE], timeout: self::PREVIEW_TIMEOUT_SECONDS, allowRedirects: false);
        } catch (ArchivistApiException $e) {
            if ($e->status === HttpResponse::HTTP_UNAUTHORIZED) {
                throw $e;
            }

            $map['preview_error'] = "The image preview was unavailable (HTTP {$e->status}).";

            return $this->map($map);
        } catch (ConnectionException) {
            $map['preview_error'] = 'The image preview did not respond. You can retry this read.';

            return $this->map($map);
        }

        $revision = $map['revision'] ?? null;
        if (! is_int($revision) || $preview->header('X-Map-Revision') !== (string) $revision) {
            $map['preview_error'] = 'The map changed during preview generation. Read it again to get the latest revision.';

            return $this->map($map);
        }

        $bytes = $preview->body();
        $size = strlen($bytes) <= self::PREVIEW_MAX_BYTES ? @getimagesizefromstring($bytes) : false;
        if (! $preview->successful() || $size === false || $size['mime'] !== 'image/png'
            || max($size[0], $size[1]) > self::PREVIEW_MAX_SIDE) {
            $map['preview_error'] = 'The API returned an invalid or oversized PNG preview.';

            return $this->map($map);
        }

        return new MapData($map, $bytes);
    }

    /** @return array<string, mixed> */
    private function mapFromLocation(Response $response): array
    {
        $maps = $response->json('data', []);
        if (! is_array($maps) || $maps === []) {
            throw ValidationException::withMessages(['location_id' => 'No maps were found at this location.']);
        }

        if (max(count($maps), $response->fluent()->integer('total')) > 1) {
            $candidates = collect($maps)->pluck('name', 'id')->all();
            throw ValidationException::withMessages([
                'map_id' => 'Multiple maps match this location. Specify a map_id. Matching IDs and names: '.json_encode($candidates, JSON_THROW_ON_ERROR),
            ]);
        }

        $map = reset($maps);

        return is_array($map) ? $map : [];
    }

    protected function map(array $data): MapData
    {
        return new MapData($data);
    }
}
