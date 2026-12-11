<?php

namespace App\Mcp\Tools\Sessions;

use App\Actions\Archivist\Sessions\GetSessionCastInsightsInput;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description(
    'Get a compact cast analysis for a game session, sized for AI analysis of how the table played: per-speaker talk share, '.
    'dominance and question metrics with rankings, table balance (Gini, turn rotation, switchbacks), per-section sentiment '.
    'and participation, plus the saved Cast Insights if any. Prefer this over get_session_cast_analysis, which returns the '.
    'full raw record (often 500KB+). `source` "exact" means the web app built the payload. '.
    '"derived" means the API built it from stored aggregates. The API filters speaker data before returning either payload.'
)]
#[IsReadOnly(true)]
#[IsDestructive(false)]
#[IsIdempotent(true)]
#[IsOpenWorld(false)]
class GetSessionCastInsightsTool extends Tool
{
    protected function action(): GetSessionCastInsightsInput
    {
        return GetSessionCastInsightsInput::make();
    }
}
