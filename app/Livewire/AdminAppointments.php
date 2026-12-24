<?php

namespace App\Livewire;

use App\Models\Appointment;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.clinic-layout')]
class AdminAppointments extends Component
{
    public function changeStatus(int $id, string $status): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
        Validator::make(['status' => $status], [
            'status' => ['required', Rule::in(array_keys(Appointment::STATUSES))],
        ])->validate();

        try {
            Appointment::findOrFail($id)->update(['status' => $status]);
        } catch (UniqueConstraintViolationException) {
            $this->addError('status', 'На это время уже есть другая активная запись.');
            return;
        }

        $this->resetErrorBag('status');
        session()->flash('clinic_status', 'Статус обновлён.');
    }

    public function render()
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        return view('livewire.admin-appointments', [
            'appointments' => Appointment::with('user')->orderByDesc('starts_at')->get(),
            'payments' => Appointment::PAYMENTS,
            'statuses' => Appointment::STATUSES,
        ]);
    }
}
