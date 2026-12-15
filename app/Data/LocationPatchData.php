<?php

namespace App\Data;

final class LocationPatchData extends LocationData
{
    public static function rules(): array
    {
        return parent::rules() + [
            'wikilink_changes' => ['nullable', 'list'],
        ];
    }
}
