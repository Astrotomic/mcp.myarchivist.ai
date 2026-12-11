<?php

namespace App\Data;

class CastInsightsInputData extends ArchivistDto
{
    public static function rules(): array
    {
        return [
            'session_id' => ['required', 'string'],
            'source' => ['required', 'string', 'in:exact,derived'],
            'payload' => ['required', 'array'],
            'insights' => ['nullable', 'array'],
            'insights_generated_at' => ['nullable', 'string', 'date'],
        ];
    }
}
