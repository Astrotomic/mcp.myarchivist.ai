<?php

namespace App\Mcp\Tools\Links;

use App\Actions\Archivist\Links\DeleteLink;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description(
    'Delete a single link between campaign records by link ID. When no other link from the same source uses '.
    'the stored alias key, this removes its matching wikilink formatting while preserving the displayed text. Distinct piped keys can share a display label. '.
    'Use bulk_link_maintenance with operation=remove for an intended campaign-wide removal.'
)]
#[IsReadOnly(false)]
#[IsDestructive(true)]
#[IsIdempotent(true)]
#[IsOpenWorld(false)]
class DeleteLinkTool extends Tool
{
    protected function action(): DeleteLink
    {
        return DeleteLink::make();
    }
}
