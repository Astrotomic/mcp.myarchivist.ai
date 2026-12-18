<?php

namespace App\Mcp\Tools\Links;

use App\Actions\Archivist\Links\ListLinks;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description(
    'List links between campaign records. Supports filtering by source/target entity and relationship alias. '.
    'World links originate in the campaign summary (from_id is the campaign ID); use get_campaign to inspect that text. '.
    'Existing piped markup may use either a full-inner or display-only alias. Match the full-inner key first; distinct keys may share a display label. Use the returned link ID for an edit. '.
    'Internal session review links are excluded.'
)]
#[IsReadOnly(true)]
#[IsDestructive(false)]
#[IsIdempotent(true)]
#[IsOpenWorld(false)]
class ListLinksTool extends Tool
{
    protected function action(): ListLinks
    {
        return ListLinks::make();
    }
}
