<?php

namespace App\Repositories;

use App\Repositories\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;

class UserRepository implements UserRepositoryInterface
{
    public function create(array $data)
    {
        return DB::table('users')->insert($data);
    }

    public function findByEmail($email)
    {
        // Raw SQL
        $users = DB::select("SELECT * FROM users WHERE email = ? LIMIT 1", [$email]);
        return $users ? $users[0] : null;
    }
}
