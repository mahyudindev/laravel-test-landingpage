<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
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
        Validator::make($input, [
            'email' => $this->emailRules(),
            'password' => $this->passwordRules(),
        ])->validate();

        // Derive a non-empty display name from the email prefix because registration collects only email and password.
        $localPart = Str::before($input['email'], '@');
        $derivedName = Str::of($localPart)
            ->replace(['.', '_', '-', '+'], ' ')
            ->squish()
            ->title()
            ->toString();

        return User::create([
            'name' => $derivedName !== '' ? $derivedName : 'User',
            'email' => $input['email'],
            'password' => $input['password'],
        ]);
    }
}
