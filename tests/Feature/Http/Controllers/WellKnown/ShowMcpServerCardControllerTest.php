<?php

namespace Tests\Feature\Http\Controllers\WellKnown;

use App\Http\Controllers\WellKnown\ShowMcpServerCardController;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\Fluent\AssertableJson;
use PHPUnit\Framework\Attributes\Test;
use Tests\FeatureTestCase;

class ShowMcpServerCardControllerTest extends FeatureTestCase
{
    #[Test]
    public function it_returns_server_card(): void
    {
        $this->getJson(action(ShowMcpServerCardController::class))
            ->assertOk()
            ->assertJson(function (AssertableJson $json): void {
                $json
                    ->whereType('serverInfo.name', 'string')
                    ->whereType('serverInfo.version', 'string')
                    ->whereType('authentication.required', 'boolean')
                    ->where('authentication.required', true)
                    ->whereType('authentication.schemes', 'array')
                    ->where('authentication.schemes', ['oauth2'])
                    ->whereType('tools', 'array')
                    ->whereType('resources', 'array')
                    ->whereType('prompts', 'array');
            });
    }

    #[Test]
    public function it_advertises_the_map_tools_and_their_oauth_requirements(): void
    {
        config()->set('services.archivist.api_key', 'local-test-key');
        Http::fake([
            '*/v1/users/me' => Http::response([
                'api_profile' => 'agent',
                'scopes' => ['agent_read', 'agent_write'],
            ]),
        ]);
        Http::preventStrayRequests();

        $card = $this->getJson(route('well-known.mcp.server-card'))->assertOk();
        $this->getJson(route('well-known.mcp'))->assertOk()
            ->assertJsonPath('server.version', $card->json('serverInfo.version'));
        Http::assertNothingSent();

        $discovered = collect($card->json('tools'))->keyBy('name');
        $listed = $this->withToken('test-token')->postJson('/mcp', [
            'jsonrpc' => '2.0',
            'method' => 'tools/list',
            'id' => 1,
        ])->assertOk();
        $runtime = collect($listed->json('result.tools'))->keyBy('name');

        $mapTools = [
            'get-location-map-tool' => ['Get location map', ['campaign_id', 'location_id'], false],
            'update-map-tool' => ['Update map', ['map_id', 'expected_revision'], true],
            'delete-map-tool' => ['Delete map', ['map_id'], true],
        ];

        foreach ($mapTools as $name => [$title, $required, $writes]) {
            $this->assertTrue($discovered->has($name), $name);
            $descriptor = $discovered->get($name);
            $this->assertSame($descriptor, $runtime->get($name), $name);
            $this->assertSame($title, $descriptor['title']);
            $this->assertSame($required, $descriptor['inputSchema']['required']);
            $this->assertSame(! $writes, $descriptor['annotations']['readOnlyHint']);
            $this->assertSame($writes, $descriptor['annotations']['destructiveHint']);
            $this->assertFalse($descriptor['annotations']['openWorldHint']);
            $this->assertSame([
                ['type' => 'oauth2', 'scopes' => $writes ? ['agent_read', 'agent_write'] : ['agent_read']],
            ], $descriptor['_meta']['securitySchemes']);
        }
    }
}
