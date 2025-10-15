<?php

namespace App\Repository;

use App\Models\User;

class AuthRepository
{
    public function __construct() {}

    /**
     * @param array $userRequest
     *
     * @return array
     */
    public function registerUser(array $userRequest): array
    {
        return User::create($userRequest)->toArray();
    }
}
