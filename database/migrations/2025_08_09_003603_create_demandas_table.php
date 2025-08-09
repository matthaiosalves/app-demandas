<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('demandas', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            $table->string('name', 120);
            $table->decimal('amount', 12, 2);
            $table->char('currency', 3)->default('BRL');
            $table->date('spent_at');

            $table->foreignId('category_id')
                ->nullable()
                ->constrained(table: 'categorias')
                ->nullOnDelete();

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['spent_at', 'category_id']);
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandas');
    }
};
