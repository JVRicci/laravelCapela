<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnosCatequeseSeeder extends Seeder
{
    /**
     * Popula os anos de catequese e crisma necessários para o sistema.
     *
     * @return void
     */
    public function run()
    {
        $anos = [
            '1° Ano',
            '2° Ano',
            '3° Ano',
            '4° Ano',
            '1° Ano de Crisma',
            '2° Ano de Crisma',
            '3° Ano de Crisma',
        ];

        foreach ($anos as $ano) {
            DB::table('anoscatequeses')->updateOrInsert(['ano' => $ano]);
        }
    }
}
