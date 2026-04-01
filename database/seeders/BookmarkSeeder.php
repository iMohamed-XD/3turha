<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Bookmark;
use App\Models\Perfume;
use App\Models\User;

class BookmarkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'test@test.com')->firstorfail();

        $perfumeIds = Perfume::pluck('id')->toArray();

        $randomPerfumeIds = array_rand($perfumeIds, 2);

        foreach ($randomPerfumeIds as $index) {
            $user->bookmarks()->attach($perfumeIds[$index]);
        }
    }
}
