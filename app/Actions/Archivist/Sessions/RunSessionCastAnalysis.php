<?php

namespace App\Actions\Archivist\Sessions;

use App\Actions\Archivist\WriteApiAction;
use App\Data\CastAnalysisRunData;
use Illuminate\Http\Client\Response;
use Illuminate\Support\ValidatedInput;

final readonly class RunSessionCastAnalysis extends WriteApiAction
{
    public static function rules(): array
    {
        return [
            'session_id' => ['required', 'string'],
        ];
    }

    protected function request(ValidatedInput $input): Response
    {
        // Metrics and sentiment are computed by the web app one after the other; a long
        // session can take around two minutes.
        return $this->client->post(
            "/v1/sessions/{$input->string('session_id')}/cast-analysis/run",
            timeout: 150,
        );
    }

    protected function map(array $data): CastAnalysisRunData
    {
        return new CastAnalysisRunData($data);
    }
}
