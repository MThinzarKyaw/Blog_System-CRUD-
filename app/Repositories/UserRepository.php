<?php

namespace App\Repositories;

use App\Repositories\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;

class UserRepository implements UserRepositoryInterface
{
    /**
     * Create a new user using Query Builder.
     *
     * @param array $data
     * @return bool
     */
    public function create(array $data): bool
    {
        return DB::table('users')->insert($data);
    }

    /**
     * Find a user using Raw SQL.
     *
     * @param string $email
     * @return object|null
     */
    public function findByEmail(string $email): ?object
    {
        // Raw SQL
        $users = DB::select("SELECT * FROM users WHERE email = ? LIMIT 1", [$email]);

        return $users ? $users[0] : null;
    }
}
