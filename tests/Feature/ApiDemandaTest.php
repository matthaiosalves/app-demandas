<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Demanda;
use App\Models\Categoria;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ApiDemandaTest extends TestCase
{
  use RefreshDatabase;

  /** @test */
  public function cria_demanda()
  {
    $cat = Categoria::factory()->create();

    $this->postJson('/api/demandas', [
      'name'        => 'Almoço',
      'amount'      => 35.90,
      'currency'    => 'BRL',
      'spent_at'    => now()->toDateString(),
      'category_id' => $cat->id
    ])->assertCreated();

    $this->assertDatabaseHas('demandas', [
      'name'     => 'Almoço',
      'currency' => 'BRL',
    ]);
  }

  /** @test */
  public function lista_demanda_filtrando_por_periodo()
  {
    Demanda::factory()->create(['spent_at' => '2025-08-01']);
    Demanda::factory()->create(['spent_at' => '2025-08-05']);
    Demanda::factory()->create(['spent_at' => '2025-07-30']);

    $res = $this->getJson('/api/demandas?start=2025-08-01&end=2025-08-31')
      ->assertOk()->json('data');

    $this->assertCount(2, $res);
  }

  /** @test */
  public function desativa_demanda()
  {
    $d = Demanda::factory()->create(['is_active' => true]);

    $this->deleteJson("/api/demandas/{$d->id}")
      ->assertOk();

    $this->assertDatabaseHas('demandas', ['id' => $d->id, 'is_active' => 0]);
  }
}
