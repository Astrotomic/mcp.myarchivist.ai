<?php

namespace App\Actions\Archivist\Maps;

use App\Actions\Archivist\WriteApiAction;
use App\Data\SuccessData;
use Illuminate\Http\Client\Response;
use Illuminate\Support\ValidatedInput;

final readonly class DeleteMap extends WriteApiAction
{
    public static function rules(): array
    {
        return ['map_id' => ['required', 'string', 'max:80', 'regex:/\A[A-Za-z0-9_-]+\z/']];
    }

    protected function request(ValidatedInput $input): Response
    {
        return $this->client->delete('/v1/maps/'.$input->string('map_id'));
    }

    protected function returnsSuccessData(): bool
    {
        return true;
    }

    protected function successData(ValidatedInput $input, Response $response): SuccessData
    {
        return new SuccessData([
            'success' => $response->successful(),
            'id' => $input->string('map_id')->toString(),
        ]);
    }

    protected function map(array $data): SuccessData
    {
        return new SuccessData($data);
    }
}
