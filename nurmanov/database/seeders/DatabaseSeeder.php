<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Database\Factories\AdminFactory;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(1)->create();
        
        DB::table('users')->insert([
            'first_name' => 'Анвар',
            'second_name' => 'Нурманов',
            'email' => 'anvarnurmanov31'.'@gmail.com',
            'password' => Hash::make('123123'),
            'birth_date' => '2005-07-23',
            'role' => 'user',
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);
      
        DB::table('users')->insert([
            'first_name' => 'Шеф',
            'second_name' => 'Шефов',
            'email' => 'chief'.'@gmail.com',
            'password' => Hash::make('123123'),
            'birth_date' => '2001-07-23',
            'role' => 'user',
            'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ]);
    }
}
