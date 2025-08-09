<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Demanda extends Model
{
  use HasFactory;

  protected $table = 'demandas';

  protected $fillable = [
    'name',
    'amount',
    'currency',
    'spent_at',
    'category_id',
    'is_active'
  ];

  protected $casts = [
    'spent_at'  => 'date',
    'amount'    => 'decimal:2',
    'is_active' => 'boolean',
  ];

  protected static function booted(): void
  {
    static::creating(function ($model) {
      if (empty($model->uuid)) {
        $model->uuid = (string) Str::uuid();
      }
    });
  }

  public function categoria()
  {
    return $this->belongsTo(Categoria::class, 'category_id');
  }

  public function scopeActive($q)
  {
    return $q->where('is_active', true);
  }
  public function scopeOnDate($q, $date)
  {
    return $q->whereDate('spent_at', $date);
  }
  public function scopeInPeriod($q, $start, $end)
  {
    return $q->whereBetween('spent_at', [$start, $end]);
  }
  public function scopeOfCategory($q, $id)
  {
    return $q->where('category_id', $id);
  }
}
