<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('perfumes_types')->truncate();
        DB::table('users')->truncate();
        DB::table('perfume_user_bookmark')->truncate();
        DB::table('resumes')->truncate();

        $this->call(TestUserSeeder::class);
        $this->call(RandomUserSeeder::class);
        $this->call(PerfumeSeeder::class);
        $this->call(BookmarkSeeder::class);
    }
}
