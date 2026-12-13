<?php

namespace App\Actions\Archivist\Maps;

use App\Actions\Archivist\WriteApiAction;
use App\Data\MapData;
use Illuminate\Http\Client\Response;
use Illuminate\Support\ValidatedInput;
use Illuminate\Validation\ValidationException;

final readonly class UpdateMap extends WriteApiAction
{
    public static function rules(): array
    {
        return [
            'map_id' => ['required', 'string', 'max:80', 'regex:/\A[A-Za-z0-9_-]+\z/'],
            'expected_revision' => ['required', 'integer', 'min:0'],
            'name' => ['filled', 'string', 'max:255'],
            'scale' => ['filled', 'string', 'in:world,region,settlement,district,site,interior,encounter'],
            'image_url' => ['filled', 'string', 'url:https', 'max:2048'],
        ];
    }

    protected function request(ValidatedInput $input): Response
    {
        if ($input->only(['name', 'scale', 'image_url']) === []) {
            throw ValidationException::withMessages(['name' => 'Provide a name, scale, or uploaded map image URL.']);
        }

        return $this->client->patch('/v1/maps/'.$input->string('map_id'), $input->except('map_id'));
    }

    protected function map(array $data): MapData
    {
        return new MapData($data);
    }
}
