# Archivist AI MCP Server

[![MIT License](https://img.shields.io/github/license/Astrotomic/mcp.myarchivist.ai.svg?label=License&color=blue&style=for-the-badge)](https://github.com/Astrotomic/mcp.myarchivist.ai/blob/master/LICENSE)
[![Treeware](https://img.shields.io/badge/Treeware-%F0%9F%8C%B3-green?style=for-the-badge)](https://plant.treeware.earth/Astrotomic/mcp.myarchivist.ai)
[![Larabelles](https://img.shields.io/badge/Larabelles-%F0%9F%A6%84-lightpink?style=for-the-badge)](https://www.larabelles.com/)

[![GitHub PHPunit Status](https://img.shields.io/github/actions/workflow/status/Astrotomic/mcp.myarchivist.ai/phpunit.yml?style=flat-square&logoColor=white&logo=github&label=PHPunit)](https://github.com/Astrotomic/mcp.myarchivist.ai/actions/workflows/phpunit.yml)
[![GitHub PHPStan Status](https://img.shields.io/github/actions/workflow/status/Astrotomic/mcp.myarchivist.ai/phpstan.yml?style=flat-square&logoColor=white&logo=github&label=PHPStan)](https://github.com/Astrotomic/mcp.myarchivist.ai/actions/workflows/phpstan.yml)
[![GitHub Pint Status](https://img.shields.io/github/actions/workflow/status/Astrotomic/mcp.myarchivist.ai/pint.yml?style=flat-square&logoColor=white&logo=github&label=Pint)](https://github.com/Astrotomic/mcp.myarchivist.ai/actions/workflows/pint.yml)
[![GitHub PHPMND Status](https://img.shields.io/github/actions/workflow/status/Astrotomic/mcp.myarchivist.ai/phpmnd.yml?style=flat-square&logoColor=white&logo=github&label=PHPMND)](https://github.com/Astrotomic/mcp.myarchivist.ai/actions/workflows/phpmnd.yml)

[![Discord](https://img.shields.io/badge/Discord-MyArchivist-5865F2?style=flat-square&logoColor=white&logo=discord)](https://discord.gg/t3yk6AWyg7)
[![Smithery](https://img.shields.io/badge/Smithery-MyArchivist-ff5601?style=flat-square)](https://smithery.ai/servers/me-26lt/archivist-ai)
[![Glama](https://img.shields.io/badge/Glama-MyArchivist-00d992?style=flat-square)](https://glama.ai/mcp/connectors/ai.myarchivist.mcp/mcp-archivist-ai)
[![mcp.so](https://img.shields.io/badge/mcp.so-MyArchivist-c96442?style=flat-square)](https://mcp.so/server/archivist-ai/Archivist%20AI)

The official [Model Context Protocol](https://modelcontextprotocol.io) (MCP) server for [Archivist AI](https://www.myarchivist.ai) -- a TTRPG campaign memory platform for game masters and players.

Registry metadata lives in [`server.json`](./server.json). Publishing to the [official MCP Registry](https://modelcontextprotocol.io/registry) is automated on version tags via [`.github/workflows/publish-mcp.yml`](./.github/workflows/publish-mcp.yml).

Connect AI assistants like Claude, ChatGPT, Cursor, Notion, and Windsurf directly to your campaign data, including characters, sessions, locations, maps, factions, items, quests, journals, key moments, hero awards, quotes, and spotlights.

## Quick Start

**MCP Server URL:** `https://mcp.myarchivist.ai/mcp`

Discord tools live on a sibling host: `https://discord.myarchivist.ai/mcp`. That is a separate MCP resource (OAuth + your recording bot) and does not replace campaign tools here.

<details>
<summary>Claude Desktop</summary>

Claude Desktop requires the [`mcp-remote`](https://github.com/geelen/mcp-remote) proxy (Node.js must be installed).

Add to your `claude_desktop_config.json` (`~/Library/Application Support/Claude/claude_desktop_config.json` on macOS, `%APPDATA%\Claude\claude_desktop_config.json` on Windows):
```json
{
  "mcpServers": {
    "archivist-ai": {
      "command": "npx",
      "args": [
        "-y",
        "mcp-remote",
        "https://mcp.myarchivist.ai/mcp",
        "--header",
        "X-API-Key:${ARCHIVIST_API_KEY}"
      ],
      "env": {
        "ARCHIVIST_API_KEY": "YOUR_API_KEY"
      }
    }
  }
}
```

Replace `YOUR_API_KEY` with your Archivist AI API key from [app.myarchivist.ai](https://app.myarchivist.ai). Restart Claude Desktop after saving.

API keys must be sent in the `X-API-Key` header. Do not put an API key in an
`Authorization: Bearer` header; Bearer credentials are reserved for OAuth access
tokens.
</details>

<details>
<summary>OpenCode</summary>

OAuth (recommended):
```json
{
  "$schema": "https://opencode.ai/config.json",
  "mcp": {
    "archivist-ai": {
      "type": "remote",
      "url": "https://mcp.myarchivist.ai/mcp"
    }
  }
}
```

To use an API key instead, disable OAuth auto-detection and send the key in
`X-API-Key`:
```json
{
  "$schema": "https://opencode.ai/config.json",
  "mcp": {
    "archivist-ai": {
      "type": "remote",
      "url": "https://mcp.myarchivist.ai/mcp",
      "oauth": false,
      "headers": {
        "X-API-Key": "{env:ARCHIVIST_API_KEY}"
      }
    }
  }
}
```
</details>

<details>
<summary>Cursor</summary>

Add to `.cursor/mcp.json` in your project:
```json
{
  "mcpServers": {
    "archivist-ai": {
      "url": "https://mcp.myarchivist.ai/mcp"
    }
  }
}
```
</details>

<details>
<summary>Windsurf</summary>

Add to your MCP configuration:
```json
{
  "mcpServers": {
    "archivist-ai": {
      "serverUrl": "https://mcp.myarchivist.ai/mcp"
    }
  }
}
```
</details>

<details>
<summary>ChatGPT</summary>

Archivist AI is available as a ChatGPT plugin. Search for "Archivist AI" in the ChatGPT plugin store.
</details>

## Example Prompts

- "List my campaigns, then summarize the most recent session of my Curse of Strahd campaign."
- "Create a new NPC named Captain Mirelle Voss, a smuggler who works for the Silver Hand faction, and link her to the Port of Dusk location."
- "Add a quest called 'Recover the Moonstone' to my campaign, then list all open quests and the characters involved."

## Available Tools

Read tools are non-destructive and idempotent. Write tools follow standard REST semantics — deletes are destructive and idempotent; PATCH is non-idempotent; PUT is idempotent. Every read tool that returns text-carrying descriptions (Character, Faction, Location, Item, Moment, Beat, Session, Journal) accepts an optional `with_links` parameter — see [Wikilinks](#wikilinks) below for why you almost always want to pass `with_links: true` before editing.

Campaign delete, session delete, creating sessions from audio (sessions can be created from text only, via `create-session-from-notes-tool`), product-view-only endpoints (beat reorder/batch-edit, campaign settings, cast/member management), multipart recording uploads, and AI image generation are intentionally not exposed.

### OAuth scopes and write access

OAuth clients that connect via `https://app.myarchivist.ai` request scopes at authorization time. Every write tool (create/update/delete + image upload) additionally requires the `agent_write` scope on the caller's token.

The MCP mirrors the API's enforcement in `tools/list`: agent clients without `agent_write` see only the read tools, and receive a "tool not found" JSON-RPC error if they attempt to call a write tool anyway. API-key credentials and non-agent OAuth clients bypass this filter — the API is the authoritative gate for them and all tools remain visible.

Existing OAuth clients that connected before `agent_write` was advertised need to re-authorize to receive a token with the new scope.

### Getting started

| Tool | Description |
|------|-------------|
| `get-started-tool` | Read-only. Where the user stands (no campaign, player only, empty campaign, has sessions), the campaign to use, the user's role, sessions remaining, whether a session can be created now (and why not), a short factual status summary, and the setup guide (the same text as the bundled `archivist-get-started` skill; omit it with `include_setup_guide: false`). |

### Campaigns

| Tool | Description |
|------|-------------|
| `list_campaigns` | List your campaigns. Returns a paginated list. |
| `get_campaign` | Get a campaign by ID, including its full published summary with wikilinks. |
| `get_campaign_stats` | Get statistics for a campaign: character count, session count, and more. |
| `create_campaign` | Create a new campaign. Subject to the account's subscription-tier campaign limit. |
| `update_campaign` | Partially update campaign metadata or its published summary. Read the summary first and preserve existing wikilinks. |

### Sessions

| Tool | Description |
|------|-------------|
| `list_sessions` | List game sessions. Filter by session type or public-only. |
| `get_session` | Get a session by ID. Optionally include related beats and moments. |
| `get_session_cast_analysis` | Get cast analysis: talk-share breakdown and core session metrics. |
| `get_session_cast_insights` | Get a compact (~20KB) cast analysis sized for AI analysis, plus saved Cast Insights. |
| `run_session_cast_analysis` | Generate a session's cast analysis if it has none (owner/admin, up to ~2 min). |
| `get_session_transcript` | Get the cleaned transcript for a game session, including utterances, full text, and aggregate stats. |
| `get_session_handout` | Get the generated session handout for a game session, including summary, outlines, spotlights, and notable moments. |
| `patch_session` | Partial update (title, session_date, summary, notes, type, public, image). Explicit-link contract for wikilinks. |
| `create-session-from-notes-tool` | Create a session from session notes or a `Speaker: text` transcript. **Uses one session from the campaign owner's allowance**, so assistants must show a preview and get the user's explicit confirmation first. The session goes to Session Review in the app; nothing is added to the campaign until the GM approves it. Requires an `idempotency_key`; a retry with the same key returns the original session instead of spending another. Owner or co-GM only. |

### Story Structure

| Tool | Description |
|------|-------------|
| `list_beats` | List beats ordered by index. Beats represent story moments (major, minor, step). |
| `get_beat` | Get a specific beat by ID. |
| `create_beat` | Create a beat. Explicit-link contract for wikilinks. |
| `update_beat` | Partially update a beat. |
| `delete_beat` | Delete a beat (child beats have parent_id cleared). |
| `list_moments` | List Key Moments (Moments) in a campaign or session. Filter by label, categories (typically `key-moment`), or kind. Includes image and presentation metadata. |
| `get_moment` | Get a Key Moment by ID, including image URL, categories, kind, and metadata. |
| `create_moment` | Create a Key Moment attached to a session. Set `categories=["key-moment"]` for a Key Moment card. Explicit-link contract for wikilinks. |
| `update_moment` | Partially update a Key Moment, including image and merged presentation metadata. |
| `delete_moment` | Delete a Key Moment. |

### Highlights

| Tool | Description |
|------|-------------|
| `list_hero_awards` | List hero awards in a campaign or session. |
| `get_hero_award` | Get a hero award by ID. |
| `create_hero_award` | Create a hero award attached to a session. |
| `update_hero_award` | Partially update a hero award. |
| `delete_hero_award` | Delete a hero award. |
| `list_quotes` | List memorable session quotes in a campaign or session. |
| `get_quote` | Get a quote by ID. |
| `create_quote` | Create a quote attached to a session (creates a recap pipeline if needed). |
| `update_quote` | Partially update a quote. |
| `delete_quote` | Delete a quote. |
| `list_spotlights` | List recap spotlights (GEMS cards, not session-handout spotlights). |
| `get_spotlight` | Get a recap spotlight by ID. |
| `create_spotlight` | Create a recap spotlight attached to a session. |
| `update_spotlight` | Partially update a recap spotlight. |
| `delete_spotlight` | Delete a recap spotlight. |

### World Building

Creatures are Character records with `type: "Creature"`. Use the existing character tools for create, read, update, and delete; pass `character_type: "Creature"` to `list_characters` to filter results, including when using `search`. Use the Creature's Character record ID for links and image uploads. For links, set `from_type` or `to_type` to `Character`; for image uploads, set `entity_type` to lowercase `character`.

| Tool | Description |
|------|-------------|
| `list_characters` | List characters in a campaign. Filter by name, type (PC/NPC/Creature), or approval status. |
| `get_character` | Get a character by ID including aliases, backstory, and `player_name`. Pass `with_properties: true` to include its Properties tables. |
| `create_character` | Create a character. Description/backstory wikilinks auto-resolve. |
| `update_character` | Partially update a character. Read with `with_links: true` before editing description/backstory. |
| `delete_character` | Delete a character. API unbrackets all inbound `[[alias]]` references automatically. |
| `list_factions` | List factions. Factions represent guilds, organisations, or other groups. |
| `get_faction` | Get a specific faction by ID. Pass `with_properties: true` to include its Properties tables. |
| `create_faction` | Create a faction. Description wikilinks auto-resolve. |
| `update_faction` | Partially update a faction. Read with `with_links: true` before editing. |
| `delete_faction` | Delete a faction. |
| `list_locations` | List locations. Locations can be nested (cities, taverns, dungeons, etc.). |
| `get_location` | Get a specific location by ID. Pass `with_properties: true` to include its Properties tables. |
| `create_location` | Create a location. Description wikilinks auto-resolve. |
| `update_location` | Partially update a location. Read with `with_links: true` before editing. |
| `delete_location` | Delete a location (child locations have parent_id cleared). |
| `list_items` | List items. Items include weapons, armour, artefacts, and other notable objects. |
| `get_item` | Get a specific item by ID. Pass `with_properties: true` to include its Properties tables. |
| `create_item` | Create an item. Description wikilinks auto-resolve. |
| `update_item` | Partially update an item. Read with `with_links: true` before editing. |
| `delete_item` | Delete an item. |
| `update_entity_properties` | Partially update the structured Properties of a character, faction, location or item (only the keys you send change; connection fields take entity ids/names or `{"add", "remove"}`). |

### Character Arc

Character Arc is available for player characters (type `PC`).

| Tool | Description |
|------|-------------|
| `get_character_arc` | A PC's arc facets grouped by theme. `status`: `approved` (canon), `pending` (awaiting review, with `run_id` and the text each update replaces) or `all` (default). |
| `create_character_arc_facet` | Add an approved facet under a theme, optionally tagged with a session. |
| `update_character_arc_facet` | Edit a facet's text, title, theme or session. A text change creates a new version (new id), as in the web app. |
| `delete_character_arc_facet` | Delete a facet; the version it replaced (if any) becomes current again. |
| `review_character_arc_run` | Approve or decline every pending change from one session-processing run. |

### Quests

| Tool | Description |
|------|-------------|
| `list_quests` | List quests with pagination. Filter by status or category. |
| `get_quest` | Get a fully expanded quest: objectives, progress log, related entities, session provenance. |
| `create_quest` | Create a quest entry. Quests do not participate in the wikilinks system. |
| `update_quest` | Partially update a quest. Lists you send replace their corresponding lists on the record; send objectives and `progress_log` entries as objects with their `id` (and optional `session_id`) to keep each entry's identity and session. |
| `delete_quest` | Delete a quest and its objectives / progress entries / related refs. |

### Journals

| Tool | Description |
|------|-------------|
| `list_journals` | List journal entries. Content omitted from list; use get_journal for full content. |
| `get_journal` | Get a journal entry by ID including full content and permission level. |
| `create_journal` | Create a journal entry. Returns `{success, id}`. |
| `update_journal` | Update a journal entry (PUT). Returns `{success, id}`. |
| `delete_journal` | Delete a journal entry (embeddings are best-effort deleted). |
| `list_journal_folders` | List journal folders ordered by path and position for tree rendering. |
| `get_journal_folder` | Get a specific journal folder by ID. |
| `create_journal_folder` | Create a journal folder (owners/admins only; path must be unique per campaign). |
| `update_journal_folder` | Update a journal folder (PUT). |
| `delete_journal_folder` | Delete a folder; entries move to the campaign root. |

### Relationships

| Tool | Description |
|------|-------------|
| `list_links` | List links between supported campaign records. Filter by source/target entity and alias. `World` links originate in the campaign summary returned by `get_campaign`. |
| `create_link` | Create a Link row between two entities (upserts if `(from_type, from_id, alias)` collides). |
| `update_link` | Rename a single link's alias, repoint it by providing both `to_type` and `to_id`, or do both while preserving the source markup. |
| `delete_link` | Delete a link and unwrap its source markup when no other link from the source uses its alias. |
| `bulk_link_maintenance` | Trigger campaign-wide link maintenance (add/remove/update) via webhook — requires an active subscription tier. |

### Location maps

| Tool | Description |
|------|-------------|
| `get-location-map-tool` | Read map metadata and the authenticated PNG path by `campaign_id` and `location_id`. Supply `map_id` when several maps match. A GM-perspective PNG preview up to 512 pixels on its longest side is included when available. Fog is applied, and the preview can contain private campaign content. |
| `update-map-tool` | Update the name, scale, or uploaded image by `map_id`. Provide the `expected_revision` from a fresh read. To replace the image, upload the source file with the Maps API and pass the resulting `image_url`. |
| `delete-map-tool` | Delete the map, its versions, and its overlays by `map_id`. The location record remains. |

Maps require campaign manager access. With agent OAuth, campaign managers use `agent_read` for map reads. Updates and deletion require a campaign owner's connection with `agent_write`. Use the Maps API to request a public or specific player export. [Archivist developer docs](https://developers.myarchivist.ai)

### Images

| Tool | Description |
|------|-------------|
| `get_image_usage` | Return the calling account's image quota for a campaign: `used`/`limit`, `tier`, `can_access`, and cycle window. |
| `init_image_upload` | Step 1 of direct upload: reserve an `object_key` and receive a presigned S3 PUT URL. The client then PUTs the raw image bytes to `upload_url` with the same `Content-Type`. Expires after `expires_in_seconds`. |
| `complete_image_upload` | Step 2 of direct upload: validate the uploaded object, run NSFW moderation, and (when `attach: true`) set the entity's `image` field to the moderated URL. |
| `delete_entity_image` | Remove an image. Provide `entity_type` + `entity_id` (detaches AND deletes the object) or `image_url` (deletes just the object). |

## Wikilinks

Descriptions, summaries, moment content, and journal bodies in Archivist AI can contain `[[Target Name|Optional Alias]]` markup that resolves to real records. Every write tool that touches a text field carrying wikilinks has to follow a small protocol to avoid destroying existing links.

### The one rule you must follow

**Always read with `with_links: true` before writing.** Every Get/List tool for Character, Faction, Location, Item, Moment, Beat, Session, and Journal accepts this parameter. The API defaults to stripping wikilinks so that read consumers get clean prose, which means a naive read/modify/write cycle will erase every `[[…]]` on the source record. Passing `with_links: true` returns the text with brackets intact so you can preserve them on write.

### Per-record contract

| Record type | Contract |
|-------------|----------|
| Character, Faction, Location, Item, Character.backstory | **Auto-resolve.** On write, the API extracts `[[…]]` from your new text, matches each against records in the same campaign, and syncs the Link table (inserts new, updates changed, deletes removed). New `[[Alias]]` markup for a matchable target creates a Link automatically. |
| GameSession, Beat, Moment | **Explicit-link only.** The API strips `[[Alias]]` markup that does NOT already have a matching Link row for that source. To add a wikilink, first call `create_link` with the correct `from_type`/`from_id`, then include `[[Alias]]` in the text on your write. |
| Journal | **Rendering-only.** Stored `[[…]]` markup renders as links on read with `with_links: true` but writes do not auto-populate the Link table. Use `create_link` (`from_type=Journal`) if you want persistent link tracking. |
| Quest | **No wikilinks.** Quest text fields are stored verbatim. Relationships are modelled via the `related_*` list fields, not wikilinks. |
| Delete (any record) | The API automatically unbrackets all `[[alias]]` references to a deleted record across every referring text field. No manual cleanup is required. |

### Renaming and repointing

- **Rename an alias**: edit inside the brackets. `[[Alice|Al]]` → `[[Alice|Ali]]`.
- **Repoint at a different target**: change the visible target name. `[[Alice]]` → `[[Alicia]]`.
- **Remove a link**: unbracket the alias in the text (auto-resolve) or call `delete_link` (explicit).
- **Campaign-wide rename or repoint** for a compendium target: use `bulk_link_maintenance` with `operation: "update"`, `new_alias`, and/or `new_target_id`. The API rewrites every referring text field in a background webhook and returns a `task_id`.

## Images

Entity images can be added to Characters, Factions, Locations, Items, Moments, Sessions, and the Campaign itself via direct upload. The MCP server does not expose an AI image generation tool — image generation remains a product feature in the Archivist AI app and a REST endpoint on the API.

### Direct upload (two-step)

For images the user already has on disk or in memory, use the presigned-URL flow:

1. Call `init_image_upload` with `campaign_id`, `entity_type`, `entity_id`, `file_name`, and `content_type` (must be `image/*`). You receive `object_key`, `upload_url`, `public_url`, and `expires_in_seconds`.
2. Your client (or a human collaborator) issues an HTTP `PUT` to `upload_url` with the raw image bytes and the same `Content-Type` header before the URL expires. This step happens outside the MCP transport.
3. Call `complete_image_upload` with `object_key`, `entity_type`, `entity_id`, and `attach` (defaults to `true`). The API validates the upload, runs NSFW moderation, and — when `attach` is true — sets the entity's `image` field to the moderated `public_url`.

Agents that cannot make arbitrary HTTP PUTs should hand the PUT step off to a human between step 1 and step 3.

### Removal

`delete_entity_image` removes an image within a campaign in one of two modes:
- **By entity**: pass `entity_type` + `entity_id`. The API detaches the image from the record AND deletes the underlying object.
- **By URL**: pass a managed `image_url` (e.g. from a previous `init_image_upload` response). Deletes just the object.

## Troubleshooting

- **Authentication fails or tools return 401:** reconnect the server and complete the OAuth sign-in again, or check that your API key is current in [app.myarchivist.ai](https://app.myarchivist.ai).
- **Write tools are missing (agent OAuth clients only):** write tools are hidden from agent OAuth clients that lack the `agent_write` scope. Reconnect and approve write access. API keys and non-agent OAuth clients always see all tools; see [OAuth scopes and write access](#oauth-scopes-and-write-access).
- **Claude Desktop does not connect:** it needs the [`mcp-remote`](https://github.com/geelen/mcp-remote) proxy and Node.js; restart Claude Desktop after editing its config.
- **A write reports a timeout:** the API may still have saved the change. Read the record back before retrying so you don't duplicate it.
- **Wikilinks disappear after an edit:** read the record with `with_links: true` before updating it. See [Wikilinks](#wikilinks).

## Privacy and Support

- **Privacy policy:** <https://www.myarchivist.ai/privacy>
- **Support and security contact:** [support@myarchivist.ai](mailto:support@myarchivist.ai)
- **Community:** [Discord](https://discord.gg/t3yk6AWyg7)
