<?php

namespace App\Services;

interface AuthServiceInterface
{
    public function registerUser(array $data);
    public function loginUser(array $credentials);
}
