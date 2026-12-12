<?php

namespace App\Data;

class CastAnalysisRunData extends ArchivistDto
{
    public static function rules(): array
    {
        return [
            'session_id' => ['required', 'string'],
            'status' => ['required', 'string'],
            'steps' => ['nullable', 'array'],
        ];
    }
}
