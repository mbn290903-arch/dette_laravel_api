<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

class ClientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'Boutiquier';
    }

    public function view(User $user, Client $client): bool
    {
        return $user->role === 'Boutiquier';
    }

    public function create(User $user): bool
    {
        return $user->role === 'Boutiquier';
    }
}