<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    public function create(array $input): User
    {
        $input['login'] = strtolower(trim($input['login'] ?? ''));
        $data = Validator::make($input, [
            ...$this->profileRules(),
            'surname' => ['required', 'string', 'max:80'],
            'patronymic' => ['nullable', 'string', 'max:80'],
            'phone' => ['required', 'regex:/^\+?[0-9 ()-]{7,20}$/'],
            'login' => ['required', 'alpha_dash:ascii', 'min:3', 'max:40', 'not_in:administrator', 'unique:users,login'],
            'password' => $this->passwordRules(),
        ])->validate();

        return User::create($data);
    }
}
