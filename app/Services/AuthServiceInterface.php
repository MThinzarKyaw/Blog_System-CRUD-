<?php

namespace App\Services;

/**
 * Interface AuthServiceInterface
 * @package App\Services
 */
interface AuthServiceInterface
{
    /**
     * @param array $data
     * @return mixed
     */
    public function registerUser(array $data);

    /**
     * @param array $credentials
     * @return bool
     */
    public function loginUser(array $credentials): bool;
}
