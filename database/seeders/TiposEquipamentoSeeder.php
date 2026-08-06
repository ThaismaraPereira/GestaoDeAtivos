<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiposEquipamentoSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            'Computador',
            'Notebook',
            'Monitor',
            'Impressora',
            'Telefone',
            'Tablet',
            'Servidor',
            'Roteador',
            'Switch',
            'Outro',
        ];

        foreach ($tipos as $nome) {
            DB::table('tipos_equipamento')->insertOrIgnore(['nome' => $nome, 'created_at' => now(), 'updated_at' => now()]);
        }
    }
}
