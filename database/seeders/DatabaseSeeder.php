<?php

namespace Database\Seeders;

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
        $this->call([
            AnosCatequeseSeeder::class,
        ]);

        if (app()->environment(['local', 'testing'])) {
            $this->call([
                AdminUserSeeder::class,
            ]);
        }
    }
}
