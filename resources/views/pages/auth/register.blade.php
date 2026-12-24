<x-layouts::auth title="Регистрация">
    <div class="flex flex-col gap-5">
        <x-auth-header title="Регистрация пациента" description="Заполните данные для записи на приём." />
        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-3">
            @csrf
            <flux:input name="surname" label="Фамилия" :value="old('surname')" required autofocus autocomplete="family-name"/>
            <flux:input name="name" label="Имя" :value="old('name')" required autocomplete="given-name"/>
            <flux:input name="patronymic" label="Отчество (при наличии)" :value="old('patronymic')" autocomplete="additional-name"/>
            <flux:input name="phone" label="Телефон" :value="old('phone')" required type="tel" autocomplete="tel"/>
            <flux:input name="email" label="Почта" :value="old('email')" required type="email" autocomplete="email"/>
            <flux:input name="login" label="Логин" :value="old('login')" required autocomplete="username"/>
            <flux:input name="password" label="Пароль" required type="password" autocomplete="new-password" viewable/>
            <flux:input name="password_confirmation" label="Повторите пароль" required type="password" autocomplete="new-password"/>
            <flux:button variant="primary" type="submit" class="w-full" data-test="register-user-button">Зарегистрироваться</flux:button>
        </form>
        <p class="text-center text-sm">Уже есть аккаунт? <flux:link :href="route('login')">Войти</flux:link></p>
    </div>
</x-layouts::auth>
