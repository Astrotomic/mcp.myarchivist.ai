<?php

namespace App\Mcp\Tools\Links;

use App\Actions\Archivist\Links\UpdateLink;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description(
    'Rename or repoint one existing wikilink by link ID. Supply a plain display alias without wikilink delimiters to change its label and update its matching source markup. '.
    'Supply both to_type and to_id to repoint it to a verified campaign entity. Omit alias for a target-only update; a legacy full-inner pipe key stays intact. Re-read the source after an update. '.
    'Both changes can be made in one request; the source record stays the same. For World links, '.
    'inspect the campaign summary with get_campaign. Use bulk_link_maintenance only for an intended campaign-wide edit.'
)]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsIdempotent(true)]
#[IsOpenWorld(false)]
class UpdateLinkTool extends Tool
{
    protected function action(): UpdateLink
    {
        return UpdateLink::make();
    }
}
