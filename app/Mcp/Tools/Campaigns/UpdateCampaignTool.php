<?php

namespace App\Mcp\Tools\Campaigns;

use App\Actions\Archivist\Campaigns\UpdateCampaign;
use App\Mcp\Tools\Tool;
use App\Mcp\WikilinkPrompts;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description(
    'Partially update a MyArchivist campaign. Only the campaign owner can update; only fields '.
    'included in the request are changed. Cannot be used on archived campaigns. To edit the published summary, '.
    'first fetch it with get_campaign and preserve its existing wikilink markup. The summary is the source '.
    'of World links. Use list_links to inspect targets and update_link to rename or repoint a single link. '.
    'If a write would remove a link, keep it or explicitly delete it if the user intended removal. '.WikilinkPrompts::MARKUP_FORMAT
)]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsIdempotent(false)]
#[IsOpenWorld(true)]
class UpdateCampaignTool extends Tool
{
    protected function action(): UpdateCampaign
    {
        return UpdateCampaign::make();
    }
}
