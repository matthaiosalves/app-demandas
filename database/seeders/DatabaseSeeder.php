<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Demanda;
use App\Models\Configuracao;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Configuracao::query()->firstOrCreate([], [
            'uuid'                 => (string) Str::uuid(),
            'valor_max_total_mes'  => 1500.00,
            'tipo_moeda'           => 'BRL',
            'warn_threshold'       => 0.05,
        ]);

        $categoriasFixas = collect([
            'Alimentação',
            'Transporte',
            'Moradia',
            'Saúde',
            'Educação',
            'Lazer',
            'Compras',
            'Serviços'
        ]);

        $categoriasFixas->each(function ($nome) {
            Categoria::firstOrCreate(
                ['name' => $nome],
                ['is_active' => true]
            );
        });

        Categoria::factory(5)->create();
        Demanda::factory(60)->create();
        Demanda::factory(10)->create([
            'spent_at' => now()->subDays(rand(0, now()->day))->format('Y-m-d'),
        ]);
    }
}
