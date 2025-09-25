<?php

namespace App\Actions\Panel\User;

use App\Mail\SendPasswordMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class ResetUserAction
{
    public function handle(User $user): array
    {
        $password = $this->generateRandomPassword(8);
        $user->password = $password;
        $user->save();

        Mail::to($user->email)
            ->queue(new SendPasswordMail($user->fullname, $password));

        return [
            'user' => $user
        ];
    }

    private function generateRandomPassword($length = 12): string {
        // Define character sets
        $upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lower = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $symbols = '!@#$%^&*()-_=+[]{}<>?';
    
        // Combine all character sets
        $all = $upper . $lower . $numbers . $symbols;
    
        // Make sure the password contains at least one character from each set
        $password = [
            $upper[random_int(0, strlen($upper) - 1)],
            $lower[random_int(0, strlen($lower) - 1)],
            $numbers[random_int(0, strlen($numbers) - 1)],
            $symbols[random_int(0, strlen($symbols) - 1)],
        ];
    
        // Fill the remaining length with random characters from the full set
        for ($i = 4; $i < $length; $i++) {
            $password[] = $all[random_int(0, strlen($all) - 1)];
        }
    
        // Shuffle to avoid predictable order
        shuffle($password);
    
        // Return the password as a string
        return implode('', $password);
    }
}