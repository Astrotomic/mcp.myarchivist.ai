<?php

namespace App\Mcp;

final class WikilinkPrompts
{
    public const MARKUP_FORMAT = 'Wikilink markup rules: default to `[[Exact Name From API]]` with no pipe, copying character_name or name byte-for-byte from list_* results. For new markup, `[[Target Name|Alias]]` can identify a target by its exact name and use a different display label. A newly resolved link uses the display alias. Existing piped markup may instead be stored under the full inner text `Target Name|Alias`; this stored key takes precedence over the display alias and distinct full-inner keys may share a display label. Preserve existing brackets verbatim, including both sides of a pipe. Use list_links to identify the actual link ID before renaming, retargeting or deleting it. For a target-only update, omit alias to keep a legacy full-inner key. Newly created or renamed aliases are plain display text without square brackets, pipes or line breaks.';

    public const UPDATE_COMPENDIUM_TEXT = 'When editing description or backstory, fetch with with_links: true and preserve all existing markup in the replacement text. Use list_links to check targets; Character description links use from_type=Character and backstory links use from_type=Backstory. New links require a unique exact campaign match. Never guess an ambiguous link; use create_link with a verified target ID if needed. Check wikilink_changes in the result and report unresolved links. If the write is blocked because a link would disappear, keep it or use the explicit link tool only if the user intended to remove it. Use the explicit link tool to change an existing target. '.self::MARKUP_FORMAT;

    public const CREATE_COMPENDIUM_TEXT = 'After drafting description (and backstory for characters), before calling create: for each entity name referenced in the text, run list_characters/list_factions/list_locations/list_items with search=<candidate name>, read only character_name or name plus aliases from matches, wrap confirmed records per the markup rules below, then include the linked text in the create payload. Compendium writes auto-create Link rows. '.self::MARKUP_FORMAT;
}
