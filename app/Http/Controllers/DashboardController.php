<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Demanda;
use App\Models\Configuracao;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
  public function index(Request $request)
  {
    $date       = $request->input('date');
    $start      = $request->input('start');
    $end        = $request->input('end');
    $categoryId = $request->integer('category_id');

    $query = Demanda::query()->with('categoria')->active()
      ->orderByDesc('spent_at')->orderByDesc('id');

    if ($date) {
      $query->onDate($date);
    }
    if ($start && $end) {
      $query->inPeriod($start, $end);
    }
    if ($categoryId) {
      $query->ofCategory($categoryId);
    }

    $perPage  = (int) $request->input('per_page', 10);
    $demandas = $query->paginate($perPage)->withQueryString();

    $cfg       = Configuracao::singleton();
    $monthFrom = now()->startOfMonth()->toDateString();
    $monthTo   = now()->endOfMonth()->toDateString();

    $totalMes = (float) Demanda::query()->active()
      ->inPeriod($monthFrom, $monthTo)
      ->sum('amount');

    $limite    = (float) $cfg->valor_max_total_mes;
    $threshold = (float) $cfg->warn_threshold;

    $statusCor = 'green';
    if ($limite > 0) {
      if ($totalMes >= $limite) {
        $statusCor = 'red';
      } elseif ($totalMes >= $limite * (1 - $threshold)) {
        $statusCor = 'yellow';
      }
    }

    return view('dashboard', [
      'demandas'   => $demandas,
      'categorias' => Categoria::orderBy('name')->active()->get(),
      'cfg'        => $cfg,
      'totalMes'   => $totalMes,
      'limite'     => $limite,
      'statusCor'  => $statusCor,
      'filtros'    => compact('date', 'start', 'end', 'categoryId', 'perPage'),
    ]);
  }

  public function storeCategoria(Request $request)
  {
    $data = $request->validate([
      'name'      => ['required', 'string', 'max:80', 'unique:categorias,name'],
      'is_active' => ['sometimes', 'boolean'],
    ]);

    Categoria::create([
      'name' => $data['name'],
      'is_active' => $data['is_active'] ?? true,
    ]);

    return back()->with('ok', 'Categoria criada.');
  }

  public function destroyCategoria(Categoria $categoria)
  {
    $categoria->update(['is_active' => false]);
    return back()->with('ok', 'Categoria desativada.');
  }

  public function storeDemanda(Request $request)
  {
    $data = $request->validate([
      'name'        => ['required', 'string', 'max:120'],
      'amount'      => ['required', 'numeric', 'min:0'],
      'spent_at'    => ['required', 'date'],
      'category_id' => ['nullable', 'integer', 'exists:categorias,id'],
      'currency'    => ['sometimes', 'string', 'size:3'],
    ]);

    Demanda::create([
      'name'        => $data['name'],
      'amount'      => $data['amount'],
      'spent_at'    => $data['spent_at'],
      'currency'    => strtoupper($data['currency'] ?? 'BRL'),
      'category_id' => $data['category_id'] ?? null,
      'is_active'   => true,
    ]);

    return back()->with('ok', 'Demanda registrada.');
  }

  public function destroyDemanda(Demanda $demanda)
  {
    $demanda->update(['is_active' => false]);
    return back()->with('ok', 'Demanda desativada.');
  }
}
