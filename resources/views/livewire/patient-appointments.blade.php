<div class="space-y-8">
    <header>
        <flux:heading size="xl" level="1">Личный кабинет пациента</flux:heading>
        <flux:text>{{ auth()->user()->fullName() }}</flux:text>
    </header>
    @if (session('clinic_status'))
        <p role="status" class="rounded-lg bg-teal-100 p-3 text-teal-900">{{ session('clinic_status') }}</p>
    @endif
    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]">
        <section class="min-w-0 rounded-xl border border-zinc-200 bg-white p-4 sm:p-6 dark:border-zinc-800 dark:bg-zinc-900">
            <flux:heading size="lg" level="2">Записаться на приём</flux:heading>
            <form wire:submit="save" class="mt-4 space-y-4">
                <flux:select wire:model.live="specialization" label="Специализация" placeholder="Выберите специализацию" required>
                    @foreach (array_keys($doctors) as $specialty) <flux:select.option :value="$specialty">{{ $specialty }}</flux:select.option> @endforeach
                </flux:select>
                <flux:select wire:key="doctor-{{ $specialization }}" wire:model="doctor" label="Врач" placeholder="Выберите врача" required>
                    @foreach ($doctors[$specialization] ?? [] as $person) <flux:select.option :value="$person">{{ $person }}</flux:select.option> @endforeach
                </flux:select>
                <div class="grid gap-3 sm:grid-cols-2">
                    <flux:input wire:model="date" type="date" label="Дата" required />
                    <flux:input wire:model="time" type="time" label="Время" required />
                </div>
                <flux:textarea wire:model="reason" label="Причина обращения" maxlength="1000" required />
                <flux:select wire:model="payment" label="Способ оплаты" placeholder="Выберите способ оплаты" required>
                    @foreach ($payments as $key => $label) <flux:select.option :value="$key">{{ $label }}</flux:select.option> @endforeach
                </flux:select>
                <flux:button type="submit" variant="primary">Создать запись</flux:button>
            </form>
        </section>
        <section class="min-w-0">
            <flux:heading size="lg" level="2" class="mb-4">Мои записи</flux:heading>
            <div class="space-y-3">
                @forelse ($appointments as $appointment)
                    <article wire:key="patient-{{ $appointment->id }}" class="min-w-0 rounded-xl border border-zinc-200 bg-white p-4 break-words dark:border-zinc-800 dark:bg-zinc-900">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <flux:heading level="3">{{ $appointment->doctor }}</flux:heading>
                            <flux:badge size="sm">{{ $statuses[$appointment->status] }}</flux:badge>
                        </div>
                        <p class="mt-2 text-sm">{{ $appointment->specialization }} · {{ $appointment->starts_at->format('d.m.Y H:i') }}</p>
                        <p class="my-2 text-sm">{{ $appointment->reason }}</p>
                        <flux:text>Оплата: {{ $payments[$appointment->payment] }}</flux:text>
                    </article>
                @empty
                    <flux:text>У вас пока нет записей.</flux:text>
                @endforelse
            </div>
        </section>
    </div>
</div>
