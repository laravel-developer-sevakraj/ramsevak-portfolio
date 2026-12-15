<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'rajsevak9@gmail.com'],
            [
                'name' => 'Ramsevak',
                'password' => Hash::make('7379556750'),
            ]
        );
    }
}