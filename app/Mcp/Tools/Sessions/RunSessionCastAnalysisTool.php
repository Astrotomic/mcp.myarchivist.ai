<?php

namespace App\Mcp\Tools\Sessions;

use App\Actions\Archivist\Sessions\RunSessionCastAnalysis;
use App\Mcp\Tools\Tool;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tools\Annotations\IsDestructive;
use Laravel\Mcp\Server\Tools\Annotations\IsIdempotent;
use Laravel\Mcp\Server\Tools\Annotations\IsOpenWorld;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description(
    'Generate the cast analysis (talk share, turn-taking and sentiment by section) for a game session that does not have one yet. '.
    'An existing analysis is left as it is. Use it when get_session_cast_insights returns "Cast analysis not found" '.
    'for a session you own or administer; then call get_session_cast_insights again. '.
    'Owner and admin only, and the session needs a transcript. Can take up to about two minutes on a long session. '.
    'It stores the derived analysis for the session but does not change the transcript or any campaign text.'
)]
#[IsReadOnly(false)]
#[IsDestructive(false)]
#[IsIdempotent(true)]
#[IsOpenWorld(false)]
class RunSessionCastAnalysisTool extends Tool
{
    protected function action(): RunSessionCastAnalysis
    {
        return RunSessionCastAnalysis::make();
    }
}
