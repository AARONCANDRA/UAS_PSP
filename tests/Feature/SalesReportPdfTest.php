<?php

namespace Tests\Feature;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesReportPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_pegawai_can_download_sales_report_pdf(): void
    {
        $pegawai = User::factory()->create([
            'role' => 'pegawai',
        ]);

        Sale::factory()->create([
            'sale_date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($pegawai)->get('/reports/sales/pdf');

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }
}
