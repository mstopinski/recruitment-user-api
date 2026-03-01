<?php

namespace App\Services;

use App\Jobs\SendWelcomeEmailJob;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function getAllUsers(int $perPage = 15): LengthAwarePaginator
    {
        return User::with('emails')->paginate($perPage);
    }

    public function createUser(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'phone_number' => $data['phone_number'],
            ]);

            $this->syncEmails($user, $data['emails']);

            return $user->load('emails');
        });
    }

    public function updateUser(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            $user->update(
                collect($data)->only(['first_name', 'last_name', 'phone_number'])->all()
            );

            if (isset($data['emails'])) {
                $this->syncEmails($user, $data['emails']);
            }

            return $user->load('emails');
        });
    }

    public function deleteUser(User $user): void
    {
        $user->delete();
    }

    public function sendWelcomeEmail(User $user): int
    {
        $user->loadMissing('emails');

        foreach ($user->emails as $email) {
            SendWelcomeEmailJob::dispatch($user, $email->email);
        }

        return $user->emails->count();
    }

    public function sendBulkWelcomeEmail(array $userIds): array
    {
        $users = User::with('emails')->whereIn('id', $userIds)->get();

        $results = [];

        foreach ($users as $user) {
            $count = 0;
            foreach ($user->emails as $email) {
                SendWelcomeEmailJob::dispatch($user, $email->email);
                $count++;
            }
            $results[] = [
                'user_id' => $user->id,
                'full_name' => $user->full_name,
                'emails_queued' => $count,
            ];
        }

        $foundIds = $users->pluck('id')->all();
        $notFound = array_values(array_diff($userIds, $foundIds));

        return [
            'sent' => $results,
            'not_found' => $notFound,
        ];
    }

    private function syncEmails(User $user, array $emails): void
    {
        $existing = $user->emails()->pluck('email', 'id');

        $toDelete = $existing->filter(fn (string $email) => !in_array($email, $emails));
        if ($toDelete->isNotEmpty()) {
            $user->emails()->whereIn('id', $toDelete->keys())->delete();
        }

        $toAdd = array_filter($emails, fn (string $email) => !$existing->contains($email));
        foreach ($toAdd as $email) {
            $user->emails()->create(['email' => $email]);
        }
    }
}
