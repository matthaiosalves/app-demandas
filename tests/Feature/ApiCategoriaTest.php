<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Categoria;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ApiCategoriaTest extends TestCase
{
  use RefreshDatabase;

  /** @test */
  public function lista_categorias_ativas()
  {
    Categoria::factory()->create(['name' => 'Alimentação', 'is_active' => true]);
    Categoria::factory()->create(['name' => 'Lazer', 'is_active' => false]);

    $res = $this->getJson('/api/categorias?only_active=1')
      ->assertOk()
      ->json('data');

    $this->assertCount(1, $res);
    $this->assertEquals('Alimentação', $res[0]['name']);
  }

  /** @test */
  public function cria_categoria()
  {
    $res = $this->postJson('/api/categorias', [
      'name' => 'Transporte'
    ])->assertCreated();

    $this->assertDatabaseHas('categorias', ['name' => 'Transporte', 'is_active' => 1]);
  }

  /** @test */
  public function desativa_categoria()
  {
    $cat = Categoria::factory()->create(['is_active' => true]);
    $this->deleteJson("/api/categorias/{$cat->id}")
      ->assertOk();

    $this->assertDatabaseHas('categorias', ['id' => $cat->id, 'is_active' => 0]);
  }
}
