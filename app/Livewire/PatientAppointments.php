<?php

namespace App\Livewire;

use App\Models\Appointment;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.clinic-layout')]
class PatientAppointments extends Component
{
    public string $specialization = '';
    public string $doctor = '';
    public string $date = '';
    public string $time = '';
    public string $reason = '';
    public string $payment = '';

    public function updatedSpecialization(): void
    {
        $this->doctor = '';
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->role === 'patient', 403);

        $data = $this->validate([
            'specialization' => ['required', Rule::in(array_keys(Appointment::DOCTORS))],
            'doctor' => ['required', Rule::in(Appointment::DOCTORS[$this->specialization] ?? [])],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'time' => ['required', 'date_format:H:i'],
            'reason' => ['required', 'string', 'max:1000'],
            'payment' => ['required', Rule::in(array_keys(Appointment::PAYMENTS))],
        ]);

        $startsAt = $data['date'].' '.$data['time'].':00';
        if (now()->format('Y-m-d H:i:s') >= $startsAt) {
            $this->addError('time', 'Укажите время в будущем.');
            return;
        }

        try {
            auth()->user()->appointments()->create([
                'specialization' => $data['specialization'],
                'doctor' => $data['doctor'],
                'starts_at' => $startsAt,
                'reason' => $data['reason'],
                'payment' => $data['payment'],
            ]);
        } catch (UniqueConstraintViolationException) {
            $this->addError('time', 'Это время уже занято. Пожалуйста, выберите другое.');
            return;
        }

        $this->reset('specialization', 'doctor', 'date', 'time', 'reason', 'payment');
        session()->flash('clinic_status', 'Запись создана.');
    }

    public function render()
    {
        abort_unless(auth()->user()?->role === 'patient', 403);

        return view('livewire.patient-appointments', [
            'appointments' => auth()->user()->appointments()->orderByDesc('starts_at')->get(),
            'doctors' => Appointment::DOCTORS,
            'payments' => Appointment::PAYMENTS,
            'statuses' => Appointment::STATUSES,
        ]);
    }
}
