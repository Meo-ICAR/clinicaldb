<?php

namespace Tests\Unit;

use App\Services\ArchiprevaleatSyncService;
use PHPUnit\Framework\TestCase;

class ArchiprevaleatSyncServiceTest extends TestCase
{
    public function test_years_since_hiv_diagnosis_and_therapy_start_are_positive(): void
    {
        $result = (new ArchiprevaleatSyncService)->transformRow([
            'visitadel' => '2026-11-17',
            'p_datahiv' => '2026-07-15',
            'Trattamentonuovodal' => '2025-11-17',
        ]);

        $this->assertSame(2026, $result['annohiv']);
        $this->assertSame(0.34, $result['anni_hiv']);
        $this->assertSame(1.0, $result['annitarv']);
    }
}
