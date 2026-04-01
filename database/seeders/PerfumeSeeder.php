<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class PerfumeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $perfumeTypes = include(database_path('seeders/data/perfume_types.php'));

        $testUserId = User::where('email', 'test@test.com')->value('id');

        $userIds = User::where('email', '!=' ,'test@test.com')->pluck('id')->toArray();

        foreach($perfumeTypes as $index => &$type){
            
            if($index<2){
                $type['user_id'] = $testUserId;
            }else{
                $type['user_id'] = $userIds[array_rand($userIds)] ;
            }

            $type['created_at'] = now();
            $type['updated_at'] = now();
        }
        DB::table('perfumes_types')->insert($perfumeTypes);
        echo'Perfumes created successfully';
    }
}
