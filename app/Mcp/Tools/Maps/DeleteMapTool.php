<?php

namespace App\Mcp\Tools\Maps;

use App\Actions\Archivist\Maps\DeleteMap;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Title;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Title('Delete map')]
#[Description('Permanently remove a map by its exact map_id, including its versions and overlays. Any child maps are unlinked. The location record is kept.')]
#[IsReadOnly(false)]
#[IsDestructive(true)]
#[IsIdempotent(true)]
#[IsOpenWorld(false)]
class DeleteMapTool extends Tool
{
    protected function action(): DeleteMap
    {
        return DeleteMap::make();
    }
}
