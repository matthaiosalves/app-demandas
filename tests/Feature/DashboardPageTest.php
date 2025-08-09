<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Demanda;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DashboardPageTest extends TestCase
{
  use RefreshDatabase;

  /** @test */
  public function abre_dashboard()
  {
    $this->get('/')
      ->assertOk()
      ->assertSee('Demandas')
      ->assertSee('Filtros');
  }

  /** @test */
  public function mostra_total_do_mes()
  {
    Demanda::factory()->create([
      'amount'   => 100.00,
      'spent_at' => now()->toDateString(),
    ]);

    $this->get('/')->assertOk()
      ->assertSee('Total do mês');
  }
}
