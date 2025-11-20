<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\NfcTag;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SoftDeletePatientTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $parent;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->parent = User::factory()->create(['role' => 'parent']);
    }

    public function test_admin_can_soft_delete_patient(): void
    {
        $patient = Patient::factory()->create();

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.patients.destroy', $patient));

        $response->assertRedirect(route('admin.patients.index'));
        $response->assertSessionHas('success');

        $this->assertSoftDeleted('patients', ['id' => $patient->id]);
    }

    public function test_soft_delete_cascades_to_appointments(): void
    {
        $patient = Patient::factory()->create();
        $appointment = Appointment::factory()->create(['patient_id' => $patient->id]);

        $this->actingAs($this->admin)
            ->delete(route('admin.patients.destroy', $patient));

        $this->assertSoftDeleted('patients', ['id' => $patient->id]);
        $this->assertSoftDeleted('appointments', ['id' => $appointment->id]);
    }

    public function test_soft_delete_cascades_to_medical_records(): void
    {
        $patient = Patient::factory()->create();
        $medicalRecord = MedicalRecord::factory()->create(['patient_id' => $patient->id]);

        $this->actingAs($this->admin)
            ->delete(route('admin.patients.destroy', $patient));

        $this->assertSoftDeleted('patients', ['id' => $patient->id]);
        $this->assertSoftDeleted('medical_records', ['id' => $medicalRecord->id]);
    }

    public function test_admin_can_view_trashed_patients(): void
    {
        $patient = Patient::factory()->create();
        $patient->delete();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.patients.trashed'));

        $response->assertStatus(200);
        $response->assertSee($patient->first_name);
        $response->assertSee($patient->last_name);
    }

    public function test_admin_can_restore_soft_deleted_patient(): void
    {
        $patient = Patient::factory()->create();
        $patient->delete();

        $response = $this->actingAs($this->admin)
            ->post(route('admin.patients.restore', $patient->id));

        $response->assertRedirect(route('admin.patients.trashed'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'deleted_at' => null,
        ]);
    }

    public function test_restore_also_restores_appointments(): void
    {
        $patient = Patient::factory()->create();
        $appointment = Appointment::factory()->create(['patient_id' => $patient->id]);

        $patient->delete();
        $patient->appointments()->delete();

        $this->actingAs($this->admin)
            ->post(route('admin.patients.restore', $patient->id));

        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'deleted_at' => null,
        ]);

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'deleted_at' => null,
        ]);
    }

    public function test_admin_can_force_delete_patient(): void
    {
        $patient = Patient::factory()->create();
        $patient->delete();

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.patients.force-delete', $patient->id));

        $response->assertRedirect(route('admin.patients.trashed'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('patients', ['id' => $patient->id]);
    }

    public function test_force_delete_removes_all_related_records(): void
    {
        $patient = Patient::factory()->create();
        $appointment = Appointment::factory()->create(['patient_id' => $patient->id]);
        $medicalRecord = MedicalRecord::factory()->create(['patient_id' => $patient->id]);
        $nfcTag = NfcTag::factory()->create(['patient_id' => $patient->id]);

        $patient->delete();
        $patient->appointments()->delete();
        $patient->medicalRecords()->delete();

        $this->actingAs($this->admin)
            ->delete(route('admin.patients.force-delete', $patient->id));

        $this->assertDatabaseMissing('patients', ['id' => $patient->id]);
        $this->assertDatabaseMissing('appointments', ['id' => $appointment->id]);
        $this->assertDatabaseMissing('medical_records', ['id' => $medicalRecord->id]);
        $this->assertDatabaseMissing('nfc_tags', ['id' => $nfcTag->id]);
    }

    public function test_parent_cannot_delete_patient(): void
    {
        $patient = Patient::factory()->create();

        $response = $this->actingAs($this->parent)
            ->delete(route('admin.patients.destroy', $patient));

        $response->assertForbidden();

        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'deleted_at' => null,
        ]);
    }

    public function test_parent_cannot_restore_patient(): void
    {
        $patient = Patient::factory()->create();
        $patient->delete();

        $response = $this->actingAs($this->parent)
            ->post(route('admin.patients.restore', $patient->id));

        $response->assertForbidden();
    }

    public function test_parent_cannot_force_delete_patient(): void
    {
        $patient = Patient::factory()->create();
        $patient->delete();

        $response = $this->actingAs($this->parent)
            ->delete(route('admin.patients.force-delete', $patient->id));

        $response->assertForbidden();
    }
}
