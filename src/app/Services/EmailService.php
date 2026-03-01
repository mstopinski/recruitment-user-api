<?php

namespace App\Services;

use App\Models\Email;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class EmailService
{
    public function getUserEmails(User $user): Collection
    {
        return $user->emails;
    }

    public function addEmail(User $user, string $email): Email
    {
        return $user->emails()->create(['email' => $email]);
    }

    public function deleteEmail(Email $email): void
    {
        $email->delete();
    }
}
