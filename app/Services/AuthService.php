<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\{Hash, Auth};

class AuthService implements AuthServiceInterface
{
    public function registerUser(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'])
        ]);
    }

    public function loginUser(array $credentials)
    {
        return Auth::attempt($credentials);
    }
}
