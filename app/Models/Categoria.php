<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Categoria extends Model
{
  use HasFactory;

  protected $table = 'categorias';

  protected $fillable = ['name', 'is_active'];

  protected $casts = ['is_active' => 'boolean'];

  protected static function booted(): void
  {
    static::creating(function ($model) {
      if (empty($model->uuid)) {
        $model->uuid = (string) Str::uuid();
      }
    });
  }

  public function demandas()
  {
    return $this->hasMany(Demanda::class, 'category_id');
  }

  public function scopeActive($q)
  {
    return $q->where('is_active', true);
  }
}
