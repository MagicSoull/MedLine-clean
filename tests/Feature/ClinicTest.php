<?php

namespace Tests\Feature;

use App\Livewire\AdminAppointments;
use App\Livewire\PatientAppointments;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ClinicTest extends TestCase
{
    use RefreshDatabase;

    private function appointment(User $user, string $reason = 'Плановый осмотр'): Appointment
    {
        return $user->appointments()->create([
            'specialization' => 'Терапия',
            'doctor' => Appointment::DOCTORS['Терапия'][0],
            'starts_at' => now()->addDay()->setTime(12, 0),
            'reason' => $reason,
            'payment' => 'card',
        ]);
    }

    public function test_patients_can_create_and_see_only_their_own_records(): void
    {
        $other = User::factory()->create();
        $this->appointment($other, 'Скрытая причина');
        $this->actingAs(User::factory()->create());
        Livewire::test(PatientAppointments::class)
            ->set('specialization', 'Кардиология')
            ->set('doctor', Appointment::DOCTORS['Кардиология'][0])
            ->set('date', now()->addDays(2)->format('Y-m-d'))
            ->set('time', '13:30')
            ->set('reason', 'Моя причина')
            ->set('payment', 'card')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Моя причина')
            ->assertSee('Новая')
            ->assertDontSee('Скрытая причина');

        $this->assertDatabaseHas('appointments', ['reason' => 'Моя причина', 'status' => 'new']);
        $this->get(route('clinic.admin'))->assertForbidden();
        Livewire::test(AdminAppointments::class)->assertForbidden();
    }

    public function test_admin_sees_patient_contacts_and_changes_status(): void
    {
        $patient = User::factory()->create();
        $appointment = $this->appointment($patient);
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)->get(route('clinic.patient'))->assertForbidden();
        $this->get(route('clinic.admin'))->assertOk();
        Livewire::test(AdminAppointments::class)
            ->assertSee($patient->fullName())
            ->assertSee($patient->phone)
            ->assertSee($patient->email)
            ->call('changeStatus', $appointment->id, 'confirmed')
            ->assertHasNoErrors()
            ->assertSee('Подтверждена')
            ->call('changeStatus', $appointment->id, 'forged')
            ->assertHasErrors('status');

        $this->assertDatabaseHas('appointments', ['id' => $appointment->id, 'status' => 'confirmed']);
    }

    public function test_a_busy_slot_cannot_be_double_booked(): void
    {
        $existing = $this->appointment(User::factory()->create());
        $this->actingAs(User::factory()->create());
        Livewire::test(PatientAppointments::class)
            ->set('specialization', $existing->specialization)
            ->set('doctor', $existing->doctor)
            ->set('date', $existing->starts_at->format('Y-m-d'))
            ->set('time', $existing->starts_at->format('H:i'))
            ->set('reason', 'Дубликат')
            ->set('payment', 'card')
            ->call('save')
            ->assertHasErrors('time');

        $this->assertDatabaseCount('appointments', 1);
    }
}
