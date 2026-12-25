<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ModeratorSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::where('name', 'moderator')->firstOrFail();

        $user = User::firstOrNew([
            'email' => 'laravelwork@mail.ru',
        ]);

        if (!$user->exists) {
            $user->name = 'Moderator';
            $user->password = Hash::make('Moderator123');
        }

        $user->role_id = $role->id;
        $user->save();
    }
}
