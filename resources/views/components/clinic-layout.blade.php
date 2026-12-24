<!DOCTYPE html>
<html lang="ru">
<head>
    @include('partials.head', ['title' => 'MedLine'])
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-900 dark:bg-zinc-950 dark:text-zinc-100">
    <header class="border-b border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="text-xl font-semibold text-teal-700 dark:text-teal-300">✚ MedLine</a>
            <nav aria-label="Основная навигация" class="flex flex-wrap items-center gap-3">
                @auth
                    <flux:button :href="route('dashboard')" size="sm">Личный кабинет</flux:button>
                    <form method="POST" action="{{ route('logout') }}">@csrf <flux:button type="submit" size="sm">Выйти</flux:button></form>
                @else
                    <flux:button :href="route('login')" size="sm">Войти</flux:button>
                    <flux:button :href="route('register')" size="sm" variant="primary">Регистрация</flux:button>
                @endauth
            </nav>
        </div>
    </header>
    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">
        {{ $slot }}
    </main>
    @fluxScripts
</body>
</html>
