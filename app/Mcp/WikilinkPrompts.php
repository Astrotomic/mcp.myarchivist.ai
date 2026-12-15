<?php

namespace App\Mcp;

final class WikilinkPrompts
{
    public const MARKUP_FORMAT = 'Wikilink markup rules: `[[Target Name|Alias]]` uses the left side only to resolve the entity; the right side becomes Link.alias (if omitted, both sides are the same string). The app renders links by matching bracket text to Link.alias — not by guessing from prose typography. Default to `[[Exact Name From API]]` with no pipe, copying character_name or name byte-for-byte from list_* results. Use `[[Target Name|Alias]]` only when the prose uses a shorter or different label than the entity name (e.g. [[Queen Whatsherface|the queen]]). Never write `[[Name|Name]]`, never put the canonical name on the left and a prose variant on the right when both refer to the same entity, and never mix straight/curly apostrophes or other look-alike characters between sides. Re-wrapped aliases from list_links must match the stored alias string exactly inside the brackets.';

    public const UPDATE_COMPENDIUM_TEXT = 'When editing description or backstory, fetch with with_links: true and preserve all existing markup in the replacement text. Use list_links to check targets; Character description links use from_type=Character and backstory links use from_type=Backstory. New links require a unique exact campaign match. Never guess an ambiguous link; use create_link with a verified target ID if needed. Check wikilink_changes in the result and report unresolved links. If the write is blocked because a link would disappear, keep it or use the explicit link tool only if the user intended to remove it. Use the explicit link tool to change an existing target. '.self::MARKUP_FORMAT;

    public const CREATE_COMPENDIUM_TEXT = 'After drafting description (and backstory for characters), before calling create: for each entity name referenced in the text, run list_characters/list_factions/list_locations/list_items with search=<candidate name>, read only character_name or name plus aliases from matches, wrap confirmed records per the markup rules below, then include the linked text in the create payload. Compendium writes auto-create Link rows. '.self::MARKUP_FORMAT;
}
