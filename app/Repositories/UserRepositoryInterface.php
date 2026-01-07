<?php

namespace App\Repositories;

interface UserRepositoryInterface
{
    /**
     * Create a new user record.
     *
     * @param array $data
     * @return bool
     */
    public function create(array $data): bool;

    /**
     * Find a user by their email address.
     *
     * @param string $email
     * @return object|null
     */
    public function findByEmail(string $email): ?object;
}
