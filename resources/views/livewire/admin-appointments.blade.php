<div class="space-y-6">
    <header>
        <flux:heading size="xl" level="1">Панель администратора</flux:heading>
        <flux:text>Все записи пациентов клиники.</flux:text>
    </header>
    @if (session('clinic_status')) <p role="status" class="rounded-lg bg-teal-100 p-3 text-teal-900">{{ session('clinic_status') }}</p> @endif
    @error('status') <p role="alert" class="text-red-600">{{ $message }}</p> @enderror
    <div class="grid gap-4 md:grid-cols-2">
        @forelse ($appointments as $appointment)
            <article wire:key="admin-{{ $appointment->id }}" class="min-w-0 rounded-xl border border-zinc-200 bg-white p-4 break-words dark:border-zinc-800 dark:bg-zinc-900">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <flux:heading level="2">{{ $appointment->user->fullName() }}</flux:heading>
                    <flux:badge size="sm">{{ $statuses[$appointment->status] }}</flux:badge>
                </div>
                <p class="mt-2 text-sm">{{ $appointment->user->phone }} · {{ $appointment->user->email }}</p>
                <p class="mt-2 text-sm">{{ $appointment->specialization }} · {{ $appointment->doctor }}</p>
                <p class="mt-1 text-sm">{{ $appointment->starts_at->format('d.m.Y H:i') }} · {{ $payments[$appointment->payment] }}</p>
                <p class="my-2 text-sm">{{ $appointment->reason }}</p>
                <flux:select label="Статус записи" wire:change="changeStatus({{ $appointment->id }}, $event.target.value)">
                    @foreach ($statuses as $key => $label) <option value="{{ $key }}" @selected($key === $appointment->status)>{{ $label }}</option> @endforeach
                </flux:select>
            </article>
        @empty
            <flux:text>Записей пока нет.</flux:text>
        @endforelse
    </div>
</div>
