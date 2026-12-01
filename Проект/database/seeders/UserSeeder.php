<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $roles = Role::pluck('id', 'name');
        $users = json_decode(file_get_contents(__DIR__.'/data/users.json'), true);

        foreach ($users as $data) {
            User::updateOrCreate(
                ['login' => $data['login']],
                [
                    'role_id' => $roles[$data['role']],
                    'last_name' => $data['last_name'],
                    'first_name' => $data['first_name'],
                    'middle_name' => $data['middle_name'],
                    'phone' => $data['phone'],
                    'email' => $data['email'],
                    'password' => 'password',
                ]
            );
        }
    }
}
