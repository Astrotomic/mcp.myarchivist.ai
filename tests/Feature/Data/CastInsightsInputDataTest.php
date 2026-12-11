<?php

namespace Tests\Unit\Data;

use App\Data\CastInsightsInputData;
use PHPUnit\Framework\Attributes\Test;
use Tests\UnitTestCase;

final class CastInsightsInputDataTest extends UnitTestCase
{
    #[Test]
    public function it_keeps_the_compact_payload_and_insights(): void
    {
        $data = new CastInsightsInputData([
            'session_id' => 'sess-1',
            'source' => 'derived',
            'payload' => ['metadata' => ['castMap' => ['Alice' => ['role' => 'Player']]]],
            'insights' => null,
            'insights_generated_at' => null,
        ]);

        $this->assertSame('sess-1', $data->session_id);
        $this->assertSame('derived', $data->source);
        $this->assertSame('Player', $data->payload['metadata']['castMap']['Alice']['role']);
        $this->assertNull($data->insights);
    }
}
