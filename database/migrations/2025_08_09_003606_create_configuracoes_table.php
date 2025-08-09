<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('configuracoes', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            $table->decimal('valor_max_total_mes', 12, 2)->default(0);
            $table->char('tipo_moeda', 3)->default('BRL');
            $table->decimal('warn_threshold', 5, 4)->default(0.05);

            $table->timestamps();
        });

        \Illuminate\Support\Facades\DB::table('configuracoes')->insert([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'valor_max_total_mes' => 0,
            'tipo_moeda' => 'BRL',
            'warn_threshold' => 0.05,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracoes');
    }
};
