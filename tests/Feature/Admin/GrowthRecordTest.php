<?php

namespace Tests\Feature\Admin;

use App\Models\GrowthRecord;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GrowthRecordTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_growth_record(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $patient = Patient::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.patients.growth.store', $patient), [
                'measurement_date' => now()->format('Y-m-d'),
                'weight' => 12.5,
                'height' => 85.0,
                'head_circumference' => 45.0,
                'weight_for_age_percentile' => 50,
                'height_for_age_percentile' => 60,
                'developmental_milestones' => 'Walking independently',
                'nutrition_notes' => 'Good appetite',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('growth_records', [
            'patient_id' => $patient->id,
            'weight' => 12.5,
            'height' => 85.0,
        ]);
    }

    public function test_bmi_is_automatically_calculated(): void
    {
        $patient = Patient::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $growthRecord = GrowthRecord::create([
            'patient_id' => $patient->id,
            'measurement_date' => now(),
            'weight' => 15.0,
            'height' => 100.0,
            'recorded_by' => $admin->id,
        ]);

        $expectedBmi = round(15.0 / ((100.0 / 100) ** 2), 2);
        $this->assertEquals($expectedBmi, $growthRecord->calculateBmi());
    }

    public function test_admin_can_view_growth_records_list(): void
    {
        $this->markTestSkipped('Index view not implemented yet');

        $admin = User::factory()->create(['role' => 'admin']);
        $patient = Patient::factory()->create();
        GrowthRecord::factory()->count(3)->create(['patient_id' => $patient->id]);

        $response = $this->actingAs($admin)
            ->get(route('admin.patients.growth.index', $patient));

        $response->assertStatus(200);
        $response->assertViewHas('growthRecords');
    }
}
