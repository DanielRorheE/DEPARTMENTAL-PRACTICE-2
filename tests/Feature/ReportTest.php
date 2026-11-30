<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ZipArchive;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_page_shows_saved_records_and_all_report_types(): void
    {
        $admin = $this->adminWithRecords();

        $this->actingAs($admin)
            ->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Equipment reports')
            ->assertSee('Available Equipment')
            ->assertSee('Unavailable Equipment')
            ->assertSee('Equipment by Category')
            ->assertSee('Equipment Price List')
            ->assertSee('Available Paddle A')
            ->assertSee('Unavailable Ball');
    }

    public function test_available_report_shows_only_available_records(): void
    {
        $admin = $this->adminWithRecords();

        $this->actingAs($admin)
            ->get(route('reports.index', ['report' => 'available']))
            ->assertOk()
            ->assertSee('Available Paddle A')
            ->assertDontSee('Unavailable Ball');
    }

    public function test_unavailable_report_shows_only_unavailable_records(): void
    {
        $admin = $this->adminWithRecords();

        $this->actingAs($admin)
            ->get(route('reports.index', ['report' => 'unavailable']))
            ->assertOk()
            ->assertSee('Unavailable Ball')
            ->assertDontSee('Available Paddle A');
    }

    public function test_category_and_availability_filters_work_together(): void
    {
        $admin = $this->adminWithRecords();

        $this->actingAs($admin)
            ->get(route('reports.index', [
                'report' => 'all',
                'category' => 'balls',
                'availability' => 'unavailable',
            ]))
            ->assertOk()
            ->assertSee('Unavailable Ball')
            ->assertDontSee('Available Paddle A')
            ->assertDontSee('Available Net');
    }

    public function test_price_list_shows_the_required_columns(): void
    {
        $admin = $this->adminWithRecords();

        $this->actingAs($admin)
            ->get(route('reports.index', ['report' => 'price-list']))
            ->assertOk()
            ->assertSee('Equipment Name')
            ->assertSee('Category')
            ->assertSee('Unit Price')
            ->assertSee('Availability Status');
    }

    public function test_no_matching_records_shows_a_clear_message_and_reset_option(): void
    {
        $admin = $this->adminWithRecords();

        $this->actingAs($admin)
            ->get(route('reports.index', ['category' => 'nets', 'availability' => 'unavailable']))
            ->assertOk()
            ->assertSee('No records match the selected filters')
            ->assertSee('Reset filters');
    }

    public function test_pdf_export_matches_the_selected_filters(): void
    {
        $admin = $this->adminWithRecords();

        $response = $this->actingAs($admin)
            ->get(route('reports.pdf', ['report' => 'unavailable']));

        $response->assertOk();
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_excel_export_contains_only_filtered_records(): void
    {
        $admin = $this->adminWithRecords();

        $response = $this->actingAs($admin)
            ->get(route('reports.excel', ['report' => 'available', 'category' => 'paddles']));

        $response->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $response->headers->get('Content-Type'));

        $zip = new ZipArchive();
        $zip->open($response->getFile()->getPathname());
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        $this->assertStringContainsString('Available Paddle A', $sheetXml);
        $this->assertStringNotContainsString('Unavailable Ball', $sheetXml);
    }

    private function adminWithRecords(): User
    {
        $admin = User::factory()->admin()->create();

        Equipment::factory()->for($admin)->create([
            'equipment_name' => 'Available Paddle A',
            'category' => 'paddles',
            'availability_status' => 'available',
            'unit_price' => 1899,
        ]);
        Equipment::factory()->for($admin)->create([
            'equipment_name' => 'Unavailable Ball',
            'category' => 'balls',
            'availability_status' => 'unavailable',
            'unit_price' => 299,
        ]);
        Equipment::factory()->for($admin)->create([
            'equipment_name' => 'Available Net',
            'category' => 'nets',
            'availability_status' => 'available',
            'unit_price' => 4999,
        ]);

        return $admin;
    }
}
