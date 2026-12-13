<?php

namespace App\Mcp\Tools\Maps;

use App\Actions\Archivist\Maps\GetLocationMap;
use App\Data\ArchivistDto;
use App\Data\MapData;
use App\Mcp\Tools\Tool;
use Illuminate\Pagination\LengthAwarePaginator;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Title;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Title('Get location map')]
#[Description('Get a location map and its authenticated image path, dimensions, and revision. When available, attach a GM-perspective PNG preview with fog applied and a maximum side of 512 pixels. The preview can contain private campaign content. Supply map_id when multiple maps belong to the location.')]
#[IsReadOnly(true)]
#[IsDestructive(false)]
#[IsIdempotent(true)]
#[IsOpenWorld(false)]
class GetLocationMapTool extends Tool
{
    protected function action(): GetLocationMap
    {
        return GetLocationMap::make();
    }

    protected function formatResponse(ArchivistDto|LengthAwarePaginator $response): Response|ResponseFactory
    {
        if (! $response instanceof MapData || $response->previewPng === null) {
            return parent::formatResponse($response);
        }

        $metadata = $response->toArray();

        return Response::make([
            Response::text(json_encode($metadata, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)),
            Response::image($response->previewPng, 'image/png'),
        ])->withStructuredContent($metadata);
    }
}
