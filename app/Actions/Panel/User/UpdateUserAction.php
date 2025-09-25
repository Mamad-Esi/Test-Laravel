<?php

namespace App\Actions\Panel\User;

use App\Models\User;

class UpdateUserAction
{
    public function handle(array $data, User $user): array
    {
        $user->update($data);
        $user->refresh();

        return [
            'user' => $user
        ];
    }
}