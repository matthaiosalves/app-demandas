<?php

namespace Database\Factories;

use App\Models\Demanda;
use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class DemandaFactory extends Factory
{
  protected $model = Demanda::class;

  public function definition(): array
  {
    return [
      'name'        => $this->faker->sentence(3),
      'amount'      => $this->faker->randomFloat(2, 5, 500),
      'currency'    => 'BRL',
      'spent_at'    => $this->faker->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
      'category_id' => fn() => Categoria::inRandomOrder()->value('id') ?? Categoria::factory()->create()->id,
      'is_active'   => true,
    ];
  }
}
