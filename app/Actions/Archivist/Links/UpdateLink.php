<?php

namespace App\Actions\Archivist\Links;

use App\Actions\Archivist\WriteApiAction;
use App\Data\LinkData;
use Illuminate\Http\Client\Response;
use Illuminate\Support\ValidatedInput;

final readonly class UpdateLink extends WriteApiAction
{
    public static function rules(): array
    {
        return [
            'campaign_id' => ['required', 'string'],
            'link_id' => ['required', 'string'],
            'alias' => ['required_without_all:to_id,to_type', 'string'],
            'to_id' => ['required_with:to_type', 'string'],
            'to_type' => ['required_with:to_id', 'string', 'in:Character,Faction,Location,Item,Moment'],
        ];
    }

    protected function request(ValidatedInput $input): Response
    {
        return $this->client->patch(
            "/v1/campaigns/{$input->string('campaign_id')}/links/{$input->string('link_id')}",
            $input->except(['campaign_id', 'link_id']),
        );
    }

    protected function map(array $data): LinkData
    {
        return new LinkData($data);
    }
}
