<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        User::updateOrCreate(['email' => 'admin@example.com'], ['name' => 'Admin', 'password' => Hash::make('admin123'), 'role' => 'admin']);
        $this->call(SampleNewsSeeder::class);
    }
}
