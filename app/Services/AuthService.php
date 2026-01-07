<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthService implements AuthServiceInterface
{
    /**
     * Register a new user in the system.
     *
     * @param array $data
     * @return User
     */
    public function registerUser(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'])
        ]);
    }

    /**
     * Attempt to authenticate a user.
     *
     * @param array $credentials
     * @return bool
     */
    public function loginUser(array $credentials): bool
    {
        return Auth::attempt($credentials);
    }
}
