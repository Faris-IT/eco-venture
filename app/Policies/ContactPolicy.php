<?php

namespace App\Policies;

use App\Models\Contact;
use App\Models\User;

class ContactPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isCustomerService();
    }

    public function view(User $user, Contact $contact): bool
    {
        return $user->isCustomerService();
    }

    public function create(User $user): bool
    {
        return $user->isCustomerService();
    }

    public function update(User $user, Contact $contact): bool
    {
        return $user->isCustomerService();
    }

    public function delete(User $user, Contact $contact): bool
    {
        return $user->isCustomerService();
    }
}