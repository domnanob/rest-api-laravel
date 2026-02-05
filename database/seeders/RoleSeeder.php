<?php

namespace Database\Seeders;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = ["admin", "user", "cooperator"];
        foreach ($roles as $key => $value) {
             DB::table("roles")->insert([
                "name" => $value,
                "created_at" => Carbon::now()->format("y-m-d H:i:s"),
                "updated_at" => Carbon::now()->format("y-m-d H:i:s")
            ]);
        }
    }
}
