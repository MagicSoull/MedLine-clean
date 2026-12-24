<x-clinic-layout>
    <section class="rounded-2xl border border-teal-200 bg-teal-50 p-6 sm:p-12 dark:border-teal-900 dark:bg-teal-950">
        <p class="mb-3 text-sm font-medium text-teal-800 dark:text-teal-300">Медицинская клиника</p>
        <h1 class="max-w-3xl text-3xl font-semibold sm:text-5xl">Запишитесь на приём в MedLine</h1>
        <p class="mt-4 max-w-xl text-zinc-700 dark:text-zinc-200">Выберите специалиста, удобное время и способ оплаты. Статус записи доступен в личном кабинете.</p>
        <div class="mt-6 flex flex-wrap gap-3">
            <flux:button :href="auth()->check() ? route('dashboard') : route('register')" variant="primary">Записаться</flux:button>
            @guest <flux:button :href="route('login')">Войти в кабинет</flux:button> @endguest
        </div>
    </section>
</x-clinic-layout>
