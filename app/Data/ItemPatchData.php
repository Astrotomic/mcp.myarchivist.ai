<?php

namespace App\Data;

final class ItemPatchData extends ItemData
{
    public static function rules(): array
    {
        return parent::rules() + [
            'wikilink_changes' => ['nullable', 'list'],
        ];
    }
}
