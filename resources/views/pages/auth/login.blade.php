<x-layouts::auth title="Вход">
    <div class="flex flex-col gap-6">
        <x-auth-header title="Вход в MedLine" description="Введите логин и пароль." />
        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4">
            @csrf
            <flux:input name="login" label="Логин" :value="old('login')" required autofocus autocomplete="username"/>
            <flux:input name="password" label="Пароль" type="password" required autocomplete="current-password" viewable />
            <flux:button variant="primary" type="submit" class="w-full" data-test="login-button">Войти</flux:button>
        </form>
        <p class="text-center text-sm">Нет аккаунта? <flux:link :href="route('register')">Зарегистрироваться</flux:link></p>
    </div>
</x-layouts::auth>
