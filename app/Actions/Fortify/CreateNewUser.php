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

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        $telefon = $this->normalizovatTelefon($input['telefon'] ?? null);

        Validator::make([...$input, 'telefon' => $telefon], [
            ...$this->profileRules(),
            'telefon' => $this->telefonRules(),
            'zobrazit_telefon' => ['nullable', 'boolean'],
            'password' => $this->passwordRules(),
        ], [
            'telefon.regex' => 'Telefon musí obsahovat 9 až 15 číslic, případně s předvolbou začínající znakem +.',
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
            'telefon' => $telefon,
            'zobrazit_telefon' => $telefon !== null && ! empty($input['zobrazit_telefon']),
        ]);
    }
}
