<?php

namespace App\Data;

final class CharacterPatchData extends CharacterData
{
    public static function rules(): array
    {
        return parent::rules() + [
            'wikilink_changes' => ['nullable', 'list'],
        ];
    }
}
