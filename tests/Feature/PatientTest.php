<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_patients(): void
    {
        $response = $this->get(route('patients.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_patients_index(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get(route('patients.index'));

        $response->assertOk();
        $response->assertViewIs('patients.index');
    }

    public function test_authenticated_user_can_create_patient(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('patients.store'), [
                'first_name' => 'Monica',
                'last_name' => 'Portillo',
                'identity_number' => '0817200000119',
                'birth_date' => '2000-01-15',
                'sex' => 'female',
                'phone' => '32346877',
                'email' => 'monica@example.com',
                'address' => 'Tegucigalpa',
                'allergies' => 'Penicilina',
                'medical_conditions' => null,
                'emergency_contact_name' => 'Maria Portillo',
                'emergency_contact_phone' => '99999999',
                'notes' => 'Paciente de prueba.',
            ]);

        $patient = Patient::first();

        $this->assertNotNull($patient);

        $response->assertRedirect(
            route('patients.show', $patient)
        );

        $this->assertDatabaseHas('patients', [
            'first_name' => 'Monica',
            'last_name' => 'Portillo',
            'identity_number' => '0817200000119',
        ]);
    }

    public function test_first_name_and_last_name_are_required(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('patients.store'), [
                'first_name' => '',
                'last_name' => '',
            ]);

        $response->assertSessionHasErrors([
            'first_name',
            'last_name',
        ]);

        $this->assertDatabaseCount('patients', 0);
    }

    public function test_identity_number_must_be_unique(): void
    {
        $user = User::factory()->create();

        Patient::create([
            'first_name' => 'Paciente',
            'last_name' => 'Uno',
            'identity_number' => '0801199900001',
        ]);

        $response = $this
            ->actingAs($user)
            ->post(route('patients.store'), [
                'first_name' => 'Paciente',
                'last_name' => 'Dos',
                'identity_number' => '0801199900001',
            ]);

        $response->assertSessionHasErrors([
            'identity_number',
        ]);

        $this->assertDatabaseCount('patients', 1);
    }

    public function test_authenticated_user_can_view_patient(): void
    {
        $user = User::factory()->create();

        $patient = Patient::create([
            'first_name' => 'Carlos',
            'last_name' => 'Lopez',
            'phone' => '98765432',
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('patients.show', $patient));

        $response->assertOk();
        $response->assertSee('Carlos');
        $response->assertSee('Lopez');
    }

    public function test_authenticated_user_can_update_patient(): void
    {
        $user = User::factory()->create();

        $patient = Patient::create([
            'first_name' => 'Carlos',
            'last_name' => 'Lopez',
            'phone' => '11111111',
        ]);

        $response = $this
            ->actingAs($user)
            ->put(route('patients.update', $patient), [
                'first_name' => 'Carlos',
                'last_name' => 'Lopez',
                'phone' => '99999999',
            ]);

        $response->assertRedirect(
            route('patients.show', $patient)
        );

        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'phone' => '99999999',
        ]);
    }

    public function test_authenticated_user_can_soft_delete_patient(): void
    {
        $user = User::factory()->create();

        $patient = Patient::create([
            'first_name' => 'Ana',
            'last_name' => 'Martinez',
        ]);

        $response = $this
            ->actingAs($user)
            ->delete(route('patients.destroy', $patient));

        $response->assertRedirect(
            route('patients.index')
        );

        $this->assertSoftDeleted('patients', [
            'id' => $patient->id,
        ]);
    }

    public function test_patients_can_be_searched(): void
    {
        $user = User::factory()->create();

        Patient::create([
            'first_name' => 'Monica',
            'last_name' => 'Portillo',
            'phone' => '32346877',
        ]);

        Patient::create([
            'first_name' => 'Juan',
            'last_name' => 'Perez',
            'phone' => '99887766',
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('patients.index', [
                'search' => 'Monica',
            ]));

        $response->assertOk();

        $response->assertSee('Monica Portillo');
        $response->assertDontSee('Juan Perez');
    }
}