<?php

namespace App\Http\Controllers;

use App\Models\Configuracao;
use Illuminate\Http\Request;

class ConfiguracaoController extends Controller
{
  public function show()
  {
    return response()->json(['data' => Configuracao::singleton()]);
  }

  public function update(Request $request)
  {
    $data = $request->validate([
      'valor_max_total_mes' => ['required', 'numeric', 'min:0'],
      'tipo_moeda'          => ['required', 'string', 'size:3'],
      'warn_threshold'      => ['sometimes', 'numeric', 'min:0', 'max:1'],
    ]);

    $cfg = Configuracao::singleton();
    $cfg->update([
      'valor_max_total_mes' => $data['valor_max_total_mes'],
      'tipo_moeda'          => strtoupper($data['tipo_moeda']),
      'warn_threshold'      => $data['warn_threshold'] ?? $cfg->warn_threshold,
    ]);

    if ($request->expectsJson()) {
      return response()->json(['data' => $cfg]);
    }

    return redirect()->route('dashboard')->with('ok', 'Configuração salva com sucesso.');
  }
}
