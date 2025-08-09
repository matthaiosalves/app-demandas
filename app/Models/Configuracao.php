<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Configuracao extends Model
{
  use HasFactory;

  protected $table = 'configuracoes';

  protected $fillable = ['valor_max_total_mes', 'tipo_moeda', 'warn_threshold'];

  protected $casts = [
    'valor_max_total_mes' => 'decimal:2',
    'warn_threshold'      => 'decimal:4',
  ];

  protected static function booted(): void
  {
    static::creating(function ($model) {
      if (empty($model->uuid)) {
        $model->uuid = (string) Str::uuid();
      }
    });
  }

  public static function singleton(): self
  {
    return static::query()->first()
      ?? static::create([
        'valor_max_total_mes' => 0,
        'tipo_moeda'          => 'BRL',
        'warn_threshold'      => 0.05,
      ]);
  }
}
