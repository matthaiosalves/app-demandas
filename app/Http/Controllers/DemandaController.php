<?php

namespace App\Http\Controllers;

use App\Models\Demanda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class DemandaController extends Controller
{
  public function index(Request $request)
  {
    $query = Demanda::query()
      ->with('categoria')
      ->active()
      ->orderByDesc('spent_at')
      ->orderByDesc('id');

    if ($request->filled('date')) {
      $query->onDate($request->date);
    }

    if ($request->filled('start') && $request->filled('end')) {
      $query->inPeriod($request->start, $request->end);
    }

    if ($request->filled('category_id')) {
      $query->ofCategory($request->integer('category_id'));
    }

    $perPage  = (int) $request->input('per_page', 10);
    $demandas = $query->paginate($perPage)->withQueryString();

    $monthStart = now()->startOfMonth()->toDateString();
    $monthEnd   = now()->endOfMonth()->toDateString();

    $totalMes = Demanda::query()
      ->active()
      ->inPeriod($monthStart, $monthEnd)
      ->sum('amount');

    return response()->json([
      'data'        => $demandas->items(),
      'pagination'  => [
        'total'        => $demandas->total(),
        'per_page'     => $demandas->perPage(),
        'current_page' => $demandas->currentPage(),
        'last_page'    => $demandas->lastPage(),
      ],
      'totais'      => [
        'mes_atual' => (float) $totalMes,
      ],
    ]);
  }

  public function store(Request $request)
  {
    $existsActiveCategory = Rule::exists('categorias', 'id');

    $validator = Validator::make(
      $request->all(),
      [
        'name'        => ['required', 'string', 'max:120'],
        'amount'      => ['required', 'numeric', 'min:0'],
        'currency'    => ['sometimes', 'string', 'size:3'],
        'spent_at'    => ['required', 'date'],
        'category_id' => ['required', 'integer', $existsActiveCategory],
        'is_active'   => ['sometimes', 'boolean'],
      ],
      [
        'category_id.required' => 'Você precisa selecionar uma categoria.',
        'category_id.exists'   => 'A categoria selecionada é inválida.',
      ],
      [
        'name'        => 'nome',
        'amount'      => 'valor',
        'currency'    => 'moeda',
        'spent_at'    => 'data',
        'category_id' => 'categoria',
      ]
    );


    if ($request->wantsJson()) {
      $validator->validate();
    } else {
      $validator->validateWithBag('demanda');
    }

    $data = $validator->validated();

    $demanda = Demanda::create([
      'name'        => $data['name'],
      'amount'      => $data['amount'],
      'currency'    => strtoupper($data['currency'] ?? 'BRL'),
      'spent_at'    => $data['spent_at'],
      'category_id' => $data['category_id'],
      'is_active'   => $data['is_active'] ?? true,
    ])->load('categoria');

    if ($request->wantsJson()) {
      return response()->json(['data' => $demanda], 201);
    }

    return back()->with('ok_demanda', 'Demanda criada com sucesso!');
  }

  public function destroy(Demanda $demanda, Request $request)
  {
    $demanda->update(['is_active' => false]);

    if ($request->wantsJson()) {
      return response()->json(['ok' => true]);
    }

    return back()->with('ok_demanda', 'Demanda desativada.');
  }
}
