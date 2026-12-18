<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\Beats\CreateBeatTool;
use App\Mcp\Tools\Beats\DeleteBeatTool;
use App\Mcp\Tools\Beats\GetBeatTool;
use App\Mcp\Tools\Beats\ListBeatsTool;
use App\Mcp\Tools\Beats\UpdateBeatTool;
use App\Mcp\Tools\Campaigns\AskCampaignTool;
use App\Mcp\Tools\Campaigns\CreateCampaignTool;
use App\Mcp\Tools\Campaigns\GetCampaignStatsTool;
use App\Mcp\Tools\Campaigns\GetCampaignTool;
use App\Mcp\Tools\Campaigns\ListCampaignsTool;
use App\Mcp\Tools\Campaigns\UpdateCampaignTool;
use App\Mcp\Tools\Characters\CreateCharacterArcFacetTool;
use App\Mcp\Tools\Characters\CreateCharacterTool;
use App\Mcp\Tools\Characters\DeleteCharacterArcFacetTool;
use App\Mcp\Tools\Characters\DeleteCharacterTool;
use App\Mcp\Tools\Characters\GetCharacterArcTool;
use App\Mcp\Tools\Characters\GetCharacterTool;
use App\Mcp\Tools\Characters\ListCharactersTool;
use App\Mcp\Tools\Characters\ReviewCharacterArcRunTool;
use App\Mcp\Tools\Characters\UpdateCharacterArcFacetTool;
use App\Mcp\Tools\Characters\UpdateCharacterTool;
use App\Mcp\Tools\Factions\CreateFactionTool;
use App\Mcp\Tools\Factions\DeleteFactionTool;
use App\Mcp\Tools\Factions\GetFactionTool;
use App\Mcp\Tools\Factions\ListFactionsTool;
use App\Mcp\Tools\Factions\UpdateFactionTool;
use App\Mcp\Tools\HeroAwards\CreateHeroAwardTool;
use App\Mcp\Tools\HeroAwards\DeleteHeroAwardTool;
use App\Mcp\Tools\HeroAwards\GetHeroAwardTool;
use App\Mcp\Tools\HeroAwards\ListHeroAwardsTool;
use App\Mcp\Tools\HeroAwards\UpdateHeroAwardTool;
use App\Mcp\Tools\Images\CompleteImageUploadTool;
use App\Mcp\Tools\Images\DeleteEntityImageTool;
use App\Mcp\Tools\Images\GetImageUsageTool;
use App\Mcp\Tools\Images\InitImageUploadTool;
use App\Mcp\Tools\Items\CreateItemTool;
use App\Mcp\Tools\Items\DeleteItemTool;
use App\Mcp\Tools\Items\GetItemTool;
use App\Mcp\Tools\Items\ListItemsTool;
use App\Mcp\Tools\Items\UpdateItemTool;
use App\Mcp\Tools\Journals\CreateJournalFolderTool;
use App\Mcp\Tools\Journals\CreateJournalTool;
use App\Mcp\Tools\Journals\DeleteJournalFolderTool;
use App\Mcp\Tools\Journals\DeleteJournalTool;
use App\Mcp\Tools\Journals\GetJournalFolderTool;
use App\Mcp\Tools\Journals\GetJournalTool;
use App\Mcp\Tools\Journals\ListJournalFoldersTool;
use App\Mcp\Tools\Journals\ListJournalsTool;
use App\Mcp\Tools\Journals\UpdateJournalFolderTool;
use App\Mcp\Tools\Journals\UpdateJournalTool;
use App\Mcp\Tools\Links\BulkLinkMaintenanceTool;
use App\Mcp\Tools\Links\CreateLinkTool;
use App\Mcp\Tools\Links\DeleteLinkTool;
use App\Mcp\Tools\Links\ListLinksTool;
use App\Mcp\Tools\Links\UpdateLinkTool;
use App\Mcp\Tools\Locations\CreateLocationTool;
use App\Mcp\Tools\Locations\DeleteLocationTool;
use App\Mcp\Tools\Locations\GetLocationTool;
use App\Mcp\Tools\Locations\ListLocationsTool;
use App\Mcp\Tools\Locations\UpdateLocationTool;
use App\Mcp\Tools\Maps\DeleteMapTool;
use App\Mcp\Tools\Maps\GetLocationMapTool;
use App\Mcp\Tools\Maps\UpdateMapTool;
use App\Mcp\Tools\Moments\CreateMomentTool;
use App\Mcp\Tools\Moments\DeleteMomentTool;
use App\Mcp\Tools\Moments\GetMomentTool;
use App\Mcp\Tools\Moments\ListMomentsTool;
use App\Mcp\Tools\Moments\UpdateMomentTool;
use App\Mcp\Tools\Onboarding\GetStartedTool;
use App\Mcp\Tools\Properties\UpdateEntityPropertiesTool;
use App\Mcp\Tools\Quests\CreateQuestTool;
use App\Mcp\Tools\Quests\DeleteQuestTool;
use App\Mcp\Tools\Quests\GetQuestTool;
use App\Mcp\Tools\Quests\ListQuestsTool;
use App\Mcp\Tools\Quests\UpdateQuestTool;
use App\Mcp\Tools\Quotes\CreateQuoteTool;
use App\Mcp\Tools\Quotes\DeleteQuoteTool;
use App\Mcp\Tools\Quotes\GetQuoteTool;
use App\Mcp\Tools\Quotes\ListQuotesTool;
use App\Mcp\Tools\Quotes\UpdateQuoteTool;
use App\Mcp\Tools\Sessions\CreateSessionFromNotesTool;
use App\Mcp\Tools\Sessions\GetSessionCastAnalysisTool;
use App\Mcp\Tools\Sessions\GetSessionCastInsightsTool;
use App\Mcp\Tools\Sessions\GetSessionHandoutTool;
use App\Mcp\Tools\Sessions\GetSessionTool;
use App\Mcp\Tools\Sessions\GetSessionTranscriptTool;
use App\Mcp\Tools\Sessions\ListSessionsTool;
use App\Mcp\Tools\Sessions\PatchSessionTool;
use App\Mcp\Tools\Sessions\RunSessionCastAnalysisTool;
use App\Mcp\Tools\Spotlights\CreateSpotlightTool;
use App\Mcp\Tools\Spotlights\DeleteSpotlightTool;
use App\Mcp\Tools\Spotlights\GetSpotlightTool;
use App\Mcp\Tools\Spotlights\ListSpotlightsTool;
use App\Mcp\Tools\Spotlights\UpdateSpotlightTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;
use Laravel\Mcp\Server\Transport\FakeTransporter;

#[Name('Archivist AI')]
#[Version('3.3.2')]
#[Instructions(<<<'INSTRUCTIONS'
`get-started-tool` returns a user's setup status and Archivist's guided setup steps. It covers requests to set up Archivist, get started, add a first session, or work in an empty campaign.

Before any onboarding save, show the specific draft, destination, format, visibility and allowance cost. Wait for a separate user reply explicitly approving that save before calling a write tool. Selecting an option, providing more details or authorizing a host tool prompt is part of the flow and does not replace that reply. Preview material changes and get a new confirmation.

Read/write access to Archivist AI TTRPG campaign data: campaigns, characters (including Properties and Character Arc), sessions, beats, key moments (moments), hero awards, quotes, spotlights, factions, locations, maps, items, quests, journals, journal folders, entity links, and entity images. Archivist AI is a campaign memory platform for tabletop RPG game masters and players.

## Location maps

`get-location-map-tool` returns dimensions and revision and can attach a PNG preview from the GM perspective with fog applied. The preview can contain private campaign content. When a location has several maps, the tool returns matching IDs and names for selection. `update-map-tool` changes a map's name, scale, or previously uploaded image and requires its current revision. `delete-map-tool` removes the specified map, its versions, and its overlays while keeping the location. With agent OAuth, campaign managers need `agent_read` for reads, and campaign owners need `agent_write` for writes.

## Creatures

Creatures use the Character tools and record IDs. Pass `type: "Creature"` to `create_character` or `update_character`, or `character_type: "Creature"` to `list_characters` (including with `search`). For links, set `from_type` or `to_type` to `Character`; for image uploads, set `entity_type` to lowercase `character`.

## Wikilinks (IMPORTANT for write tools)

Textual references between records use `[[Target Name|Optional Alias]]` markup. The API handles wikilinks differently by record type. An edit replaces the supplied text field, not just the changed words. Before editing any text field that carries wikilinks, always:

1. **Read first with `with_links: true`** — every Get/List tool for Character, Faction, Location, Item, Moment, Beat, Session, and Journal now accepts this parameter (default false to preserve legacy behavior). Without it, stored text comes back with wikilinks stripped and is not a safe source for an edit.

2. **Preserve existing markup** — copy `[[Alice|Al]]` verbatim from the source. For compendium text, removing an existing link from the submitted text blocks the save. For an intentional removal, use `list_links` to identify the link ID, then `delete_link` and edit the updated text. To repoint an existing link, pass its link ID and the verified target ID to `update_link`.

3. **Understand the per-type contract**:
   - **Compendium entities (Character/Faction/Location/Item + Character.backstory)** — New brackets create a link only on a unique exact campaign match. Existing targets are preserved. Review the `wikilink_changes` response for additions and unresolved labels. If a label is ambiguous and the correct entity is known, use `create_link` with its actual ID.
   - **Sessions, Beats, Moments** — Explicit-link only: new `[[Alias]]` markup in `summary`/`description`/`content` is **stripped unless a matching Link already exists** for that source. To add a wikilink, first call `create_link` with the correct `from_type`/`from_id`, then update the text with `[[Alias]]`.
   - **Journals** — Rendering-only: `[[…]]` in stored content is honored on read with `with_links: true`, but writes do not auto-populate the Link table. Use `create_link` (from_type=Journal) if you want persistent link tracking.
   - **Deletes** — When you delete a Character/Faction/Location/Item/Moment, the API automatically unbrackets all `[[alias]]` references to it across every referring record. No manual cleanup is required.

4. **When updating compendium text (description / backstory)** — use this order every time:
   1. Fetch the entity with `with_links: true`.
   2. Call `list_links` with `from_id` = the entity's id and `from_type` = `Character`, `Backstory`, `Faction`, `Location`, or `Item`, matching the text field. Keep the original bracket text and corresponding link IDs and aliases in memory.
   3. Draft or rewrite the prose.
   4. Preserve existing bracket text wherever the linked reference remains, including the full contents of piped markup. Re-read the source after an explicit link edit.
   5. **Discovery pass:** for other proper nouns / entity references in the draft, call `list_characters`, `list_factions`, `list_locations`, and/or `list_items` with the `search` parameter — one call per candidate name. Read only `character_name` or `name` (and `aliases` when present) from matches; do not ingest full `description` bodies unless you need detail. Paginate only when search is inconclusive — there is no separate "names only" endpoint.
   6. Wrap confirmed matches per the **Wikilink markup format** rules below. Use `create_link` only for a verified explicit target if text alone is ambiguous.
   7. Write with the matching update tool and report any unresolved labels.

5. **When creating compendium records from scratch** — after drafting text, run the discovery pass (steps 5–6 above) before the create call, then include all resolved `[[wikilinks]]` in the initial payload.

6. **Wikilink markup format (do not get this wrong)**:
   - For new markup, `[[Target Name|Alias]]` supplies the exact entity name on the left and the visible label on the right. Newly resolved API links use the display alias.
   - An existing piped reference can have either `Link.alias = Target Name|Alias` or `Link.alias = Alias`. If a matching full-inner key exists, it takes precedence over the display-only key. Distinct full-inner keys may share a display label. Keep each original bracket span intact and identify the correct link ID before editing a relationship.
   - **Default:** when prose uses an entity's full name, write `[[Exact Name From API]]` with **no pipe**. Copy `character_name` or `name` byte-for-byte from `list_*` results; do not copy typography from surrounding prose (e.g. do not substitute curly apostrophes for straight ones).
   - **Pipe only when the visible label differs from the entity name**, e.g. `[[Queen Whatsherface|the queen]]` where the prose says "the queen".
   - Avoid redundant pipes such as `[[Name|Name]]` and copy exact names and typography.
   - To retarget a legacy full-inner key, call `update_link` with both target fields and omit `alias`; the full stored key stays intact. Create and rename aliases with plain display text without square brackets, pipes or line breaks.

## Properties and Character Arc

- **Properties** are the structured fields on characters, factions, locations and items (for PCs: Identity, such as class/species/alignment, and Connections, such as allies/memberships/signature_item; for other entities a General table). Read them with `with_properties: true` on `get_character` / `get_faction` / `get_location` / `get_item`; write them with `update_entity_properties` (partial: only the keys you send change). Connection fields hold entity references: write them with entity ids (from `connections[].id`) or exact names, and use `{"add": [...], "remove": [...]}` to change one membership without resending the list. Properties do not affect wikilinks, so keep descriptions and properties consistent yourself when a fact changes (e.g. a new faction membership usually belongs in both).
- **Character Arc** (PCs only) is a per-theme list of facets, each tagged with a session. Read it with `get_character_arc`. Session processing proposes arc changes that stay `pending` until reviewed: list them with `status: "pending"` (each has `run_id` and, for updates, `previous_description`), fix individual facets with `update_character_arc_facet` / `delete_character_arc_facet` if needed, then `review_character_arc_run` with `approve` or `decline`. Editing a facet's text creates a new version with a new id; always use the id returned by the last write.

## Retries after timeouts

If a write tool reports that the API did not respond in time, the change may still have been saved. Read the record back before retrying; never blindly repeat a create or an append.

## Images

Entity images (Character, Faction, Location, Item, Moment, Session, Campaign/World) are added by direct upload:

- **Direct upload** — Two-step flow. Call `init_image_upload` to receive a presigned S3 PUT URL (`upload_url`), then have your client `PUT` the raw image bytes to that URL with the same `Content-Type` header. Once the PUT succeeds, call `complete_image_upload` (with the returned `object_key`) to run NSFW moderation and, when `attach: true`, set the entity's `image` field to the moderated `public_url`. If your agent cannot perform arbitrary HTTP PUTs, hand off the PUT to a human collaborator between the two tools.
- **Quota** — `get_image_usage` reports the account's image feature quota for a campaign (`used`/`limit`, `tier`, `can_access`, cycle window).

Use `delete_entity_image` to detach and clean up either by `entity_type` + `entity_id` (detaches AND deletes the object) or by managed `image_url` (deletes just the object).

## Excluded operations

Campaign delete, session delete, creating sessions from audio (only text, via `create-session-from-notes-tool`), product-view-only operations (beat reorder/batch-edit, campaign settings, cast/member management), and multipart recording uploads are intentionally not exposed as MCP tools in this version.

AI image generation is also not exposed. Entity art can be uploaded and attached (see Images above), but there is no tool that generates it — that stays in the Archivist AI app. Do not tell the user you can generate campaign art; direct them to the app instead.
INSTRUCTIONS)]
final class ArchivistServer extends Server
{
    public int $maxPaginationLength = 100;

    public int $defaultPaginationLength = 100;

    protected array $tools = [
        // Onboarding
        GetStartedTool::class,

        // Campaigns
        ListCampaignsTool::class,
        GetCampaignTool::class,
        GetCampaignStatsTool::class,
        AskCampaignTool::class,
        CreateCampaignTool::class,
        UpdateCampaignTool::class,

        // Characters
        ListCharactersTool::class,
        GetCharacterTool::class,
        CreateCharacterTool::class,
        UpdateCharacterTool::class,
        DeleteCharacterTool::class,

        // Character Arc
        GetCharacterArcTool::class,
        CreateCharacterArcFacetTool::class,
        UpdateCharacterArcFacetTool::class,
        DeleteCharacterArcFacetTool::class,
        ReviewCharacterArcRunTool::class,

        // Properties (characters, factions, locations, items)
        UpdateEntityPropertiesTool::class,

        // Sessions
        ListSessionsTool::class,
        GetSessionTool::class,
        GetSessionCastAnalysisTool::class,
        GetSessionCastInsightsTool::class,
        GetSessionHandoutTool::class,
        GetSessionTranscriptTool::class,
        PatchSessionTool::class,
        RunSessionCastAnalysisTool::class,
        CreateSessionFromNotesTool::class,

        // Beats
        ListBeatsTool::class,
        GetBeatTool::class,
        CreateBeatTool::class,
        UpdateBeatTool::class,
        DeleteBeatTool::class,

        // Key Moments (Moments)
        ListMomentsTool::class,
        GetMomentTool::class,
        CreateMomentTool::class,
        UpdateMomentTool::class,
        DeleteMomentTool::class,

        // Hero Awards
        ListHeroAwardsTool::class,
        GetHeroAwardTool::class,
        CreateHeroAwardTool::class,
        UpdateHeroAwardTool::class,
        DeleteHeroAwardTool::class,

        // Quotes
        ListQuotesTool::class,
        GetQuoteTool::class,
        CreateQuoteTool::class,
        UpdateQuoteTool::class,
        DeleteQuoteTool::class,

        // Spotlights
        ListSpotlightsTool::class,
        GetSpotlightTool::class,
        CreateSpotlightTool::class,
        UpdateSpotlightTool::class,
        DeleteSpotlightTool::class,

        // Factions
        ListFactionsTool::class,
        GetFactionTool::class,
        CreateFactionTool::class,
        UpdateFactionTool::class,
        DeleteFactionTool::class,

        // Locations
        ListLocationsTool::class,
        GetLocationTool::class,
        CreateLocationTool::class,
        UpdateLocationTool::class,
        DeleteLocationTool::class,

        // Maps
        GetLocationMapTool::class,
        UpdateMapTool::class,
        DeleteMapTool::class,

        // Items
        ListItemsTool::class,
        GetItemTool::class,
        CreateItemTool::class,
        UpdateItemTool::class,
        DeleteItemTool::class,

        // Quests
        ListQuestsTool::class,
        GetQuestTool::class,
        CreateQuestTool::class,
        UpdateQuestTool::class,
        DeleteQuestTool::class,

        // Journals
        ListJournalsTool::class,
        GetJournalTool::class,
        CreateJournalTool::class,
        UpdateJournalTool::class,
        DeleteJournalTool::class,

        // Journal Folders
        ListJournalFoldersTool::class,
        GetJournalFolderTool::class,
        CreateJournalFolderTool::class,
        UpdateJournalFolderTool::class,
        DeleteJournalFolderTool::class,

        // Links
        ListLinksTool::class,
        CreateLinkTool::class,
        UpdateLinkTool::class,
        DeleteLinkTool::class,
        BulkLinkMaintenanceTool::class,

        // Images
        GetImageUsageTool::class,
        InitImageUploadTool::class,
        CompleteImageUploadTool::class,
        DeleteEntityImageTool::class,
    ];

    public static function fake(): self
    {
        return new ArchivistServer(new FakeTransporter);
    }
}
