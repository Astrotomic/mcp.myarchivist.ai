<?php

namespace App\Data;

final class FactionPatchData extends FactionData
{
    public static function rules(): array
    {
        return parent::rules() + [
            'wikilink_changes' => ['nullable', 'list'],
        ];
    }
}
