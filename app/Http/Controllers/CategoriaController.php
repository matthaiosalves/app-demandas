<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
  public function index(Request $request)
  {
    $onlyActive = $request->boolean('only_active', true);

    $query = Categoria::query()->orderBy('name');
    if ($onlyActive) {
      $query->active();
    }

    return response()->json([
      'data' => $query->get(),
    ]);
  }

  public function store(Request $request)
  {
    $data = $request->validate([
      'name'      => ['required', 'string', 'max:80', 'unique:categorias,name'],
      'is_active' => ['sometimes', 'boolean'],
    ]);

    $categoria = Categoria::create([
      'name'      => $data['name'],
      'is_active' => $data['is_active'] ?? true,
    ]);

    return response()->json(['data' => $categoria], 201);
  }

  public function destroy(Categoria $categoria)
  {
    $categoria->update(['is_active' => false]);
    return response()->json(['ok' => true]);
  }
}
