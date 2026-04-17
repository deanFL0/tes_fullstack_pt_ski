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
        DB::table('tbl_quota_stand')->insert([
            ['kd_stand' => 'FT', 'quota_harian' => 50],
            ['kd_stand' => 'LK', 'quota_harian' => 30],
        ]);
    }
}
