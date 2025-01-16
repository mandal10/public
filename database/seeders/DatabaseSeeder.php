<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $data = [
                    'name'       => "Admin" ??'',
                    'email'      => "admin@gmail.com" ??'',
                    'password'   => Hash::make('123456') ??'',  
                    'status'=> 1
                ];
        User::create($data);
    }
}
