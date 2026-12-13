<?php

namespace App\Data;

use Illuminate\Support\Arr;

class MapData extends ArchivistDto
{
    public function __construct(array $attributes, public readonly ?string $previewPng = null)
    {
        parent::__construct(Arr::only($attributes, array_keys(static::rules())));
    }

    public static function rules(): array
    {
        return [
            'id' => ['required', 'string'],
            'campaign_id' => ['required', 'string'],
            'location_id' => ['nullable', 'string'],
            'name' => ['required', 'string'],
            'scale' => ['required', 'string'],
            'revision' => ['required', 'integer'],
            'width' => ['nullable', 'integer'],
            'height' => ['nullable', 'integer'],
            'extent_width_km' => ['nullable', 'numeric'],
            'extent_height_km' => ['nullable', 'numeric'],
            'display_distance_unit' => ['nullable', 'string'],
            'encounter_grid' => ['nullable', 'array'],
            'image_path' => ['nullable', 'string'],
            'preview_error' => ['nullable', 'string'],
        ];
    }
}
