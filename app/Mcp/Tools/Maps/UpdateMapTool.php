<?php

namespace App\Mcp\Tools\Maps;

use App\Actions\Archivist\Maps\UpdateMap;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Title;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Title('Update map')]
#[Description('Update an existing map name, scale, or current image by exact map_id. Requires the expected_revision from a recent map read. An image replacement uses the image_url returned by the Archivist map upload flow after the file is uploaded.')]
#[IsReadOnly(false)]
#[IsDestructive(true)]
#[IsIdempotent(false)]
#[IsOpenWorld(false)]
class UpdateMapTool extends Tool
{
    protected function action(): UpdateMap
    {
        return UpdateMap::make();
    }
}
