<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'id' => 1,
                'name' => 'Admin',
                'samaccountname' => 'admin',
                'email' => 'admin@admin.com',
                'password' => bcrypt('password'),
                'remember_token' => null,
            ],
            [
                'id' => 2,
                'name' => 'User',
                'samaccountname' => 'user',
                'email' => 'user@user.com',
                'password' => bcrypt('password'),
                'remember_token' => null,
            ],
        ];
        User::insert($users);

        User::findOrFail(1)->roles()->sync(1);
        User::findOrFail(2)->roles()->sync(2);

        $maxId = User::max('id');
        DB::statement("SELECT setval('users_id_seq', ($maxId))");
    }
}