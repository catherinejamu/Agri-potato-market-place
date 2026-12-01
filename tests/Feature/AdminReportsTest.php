<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_reports_page_shows_report_type_dropdown(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)->get(route('admin.reports'));

        $response->assertStatus(200);
        $response->assertSee('Report Type');
        $response->assertSee('Sales Report');
        $response->assertSee('Users Report');
        $response->assertSee('Products Report');
    }
}
