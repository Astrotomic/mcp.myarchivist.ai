<?php

namespace Tests\Feature\Mcp\Tools;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\Test;
use Tests\FeatureTestCase;

final class MapToolsTest extends FeatureTestCase
{
    private const BASE_URL = 'https://api.myarchivist.test';

    private const SELECTION = ['campaign_id' => 'world_1', 'location_id' => 'location_1'];

    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a2FsAAAAASUVORK5CYII=';

    protected function setUp(): void
    {
        parent::setUp();
        config()->set('services.archivist.base_url', self::BASE_URL);
        Http::preventStrayRequests();
    }

    #[Test]
    public function location_map_attaches_a_bounded_native_png_and_returns_authenticated_path(): void
    {
        Http::fake([
            self::BASE_URL.'/v1/maps?*' => Http::response(['data' => [$this->map()], 'total' => 1]),
            self::BASE_URL.'/v1/maps/map_1/image?*' => Http::response(base64_decode(self::PNG), 200, [
                'Content-Type' => 'image/png',
                'X-Map-Revision' => '5',
            ]),
        ]);

        $result = $this->tool('get-location-map-tool', self::SELECTION);

        $result->assertOk()
            ->assertJsonPath('result.structuredContent.width', 800)
            ->assertJsonPath('result.structuredContent.revision', 5)
            ->assertJsonPath('result.structuredContent.image_path', '/v1/maps/map_1/image?visibility=gm&fog=true')
            ->assertJsonMissingPath('result.structuredContent.image_url')
            ->assertJsonPath('result.content.1.type', 'image')
            ->assertJsonPath('result.content.1.mimeType', 'image/png');
        Http::assertSent(fn (Request $request): bool => str_contains($request->url(), 'max_side=512')
            && $request->hasHeader('X-API-Key', 'test-key'));
    }

    #[Test]
    public function ambiguous_location_does_not_select_or_download_a_map(): void
    {
        Http::fake([
            self::BASE_URL.'/v1/maps?*' => Http::response(['data' => [$this->map()], 'total' => 2]),
        ]);

        $this->tool('get-location-map-tool', self::SELECTION)
            ->assertOk()->assertJsonPath('result.isError', true);
        Http::assertSentCount(1);
    }

    #[Test]
    public function explicitly_selected_map_must_belong_to_the_requested_location(): void
    {
        Http::fake([
            self::BASE_URL.'/v1/maps/map_1' => Http::response([...$this->map(), 'location_id' => 'other']),
        ]);

        $this->tool('get-location-map-tool', [...self::SELECTION, 'map_id' => 'map_1'])
            ->assertOk()->assertJsonPath('result.isError', true);
        Http::assertSentCount(1);
    }

    #[Test]
    public function changed_preview_revision_returns_metadata_without_mixing_image_versions(): void
    {
        Http::fake([
            self::BASE_URL.'/v1/maps/map_1' => Http::response($this->map()),
            self::BASE_URL.'/v1/maps/map_1/image?*' => Http::response(base64_decode(self::PNG), 200, ['X-Map-Revision' => '6']),
        ]);

        $this->tool('get-location-map-tool', [...self::SELECTION, 'map_id' => 'map_1'])
            ->assertOk()->assertJsonPath('result.structuredContent.revision', 5)
            ->assertJsonPath('result.structuredContent.preview_error', 'The map changed during preview generation. Read it again to get the latest revision.')
            ->assertJsonMissingPath('result.content.1');
    }

    #[Test]
    public function update_requires_the_revision_and_delete_handles_no_content(): void
    {
        Http::fake(function (Request $request) {
            return match ($request->method()) {
                'PATCH' => Http::response([...$this->map(), 'revision' => 6, 'name' => 'New title']),
                'DELETE' => Http::response(status: 204),
            };
        });

        $input = ['map_id' => 'map_1', 'name' => 'New title'];
        $this->tool('update-map-tool', $input)->assertOk()->assertJsonPath('result.isError', true);
        Http::assertNothingSent();

        $this->tool('update-map-tool', [...$input, 'expected_revision' => 5])
            ->assertOk()->assertJsonPath('result.structuredContent.revision', 6);
        Http::assertSent(fn (Request $request): bool => $request->method() === 'PATCH'
            && $request->url() === self::BASE_URL.'/v1/maps/map_1'
            && $request->data() === ['expected_revision' => 5, 'name' => 'New title']);
        $this->tool('delete-map-tool', ['map_id' => 'map_1'])
            ->assertOk()->assertJsonPath('result.structuredContent.success', true);
    }

    private function map(): array
    {
        return [
            ...self::SELECTION,
            'id' => 'map_1',
            'name' => 'Cave',
            'scale' => 'encounter',
            'revision' => 5,
            'width' => 800,
            'height' => 640,
            'image_url' => 'https://r2.example.test/map.png',
        ];
    }

    private function tool(string $name, array $arguments): TestResponse
    {
        return $this->withHeader('X-API-Key', 'test-key')->postJson('/mcp', [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'tools/call',
            'params' => ['name' => $name, 'arguments' => $arguments],
        ]);
    }
}
