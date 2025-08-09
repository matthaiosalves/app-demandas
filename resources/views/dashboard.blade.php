@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
  <div class="md:col-span-2 space-y-6">
    
    <section class="bg-white border rounded-lg p-4">
      <h2 class="font-semibold mb-3">Filtros</h2>
      <form method="get" class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <div>
          <label class="text-sm text-gray-600">Data</label>
          <input type="date" name="date" value="{{ $filtros['date'] ?? '' }}" class="w-full border rounded px-3 py-2">
        </div>
        <div>
          <label class="text-sm text-gray-600">Início</label>
          <input type="date" name="start" value="{{ $filtros['start'] ?? '' }}" class="w-full border rounded px-3 py-2">
        </div>
        <div>
          <label class="text-sm text-gray-600">Fim</label>
          <input type="date" name="end" value="{{ $filtros['end'] ?? '' }}" class="w-full border rounded px-3 py-2">
        </div>
        <div>
          <label class="text-sm text-gray-600">Categoria</label>
          <select name="category_id" class="w-full border rounded px-3 py-2">
            <option value="">Todas</option>
            @foreach($categorias as $c)
              <option value="{{ $c->id }}" @selected(($filtros['categoryId'] ?? null) == $c->id)>{{ $c->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="md:col-span-4 flex gap-3">
          <button class="px-4 py-2 bg-gray-900 text-white rounded">Aplicar</button>
          <a href="{{ route('dashboard') }}" class="px-4 py-2 border rounded">Limpar</a>
        </div>
      </form>
    </section>

    <section class="bg-white border rounded-lg p-4">
      <h2 class="font-semibold mb-3">Demandas</h2>

      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead>
            <tr class="text-left text-gray-600 border-b">
              <th class="py-2 pr-4">Data</th>
              <th class="py-2 pr-4">Nome</th>
              <th class="py-2 pr-4">Categoria</th>
              <th class="py-2 pr-4">Valor</th>
              <th class="py-2">Ações</th>
            </tr>
          </thead>
          <tbody>
            @forelse($demandas as $d)
              <tr class="border-b">
                <td class="py-2 pr-4">{{ $d->spent_at->format('d/m/Y') }}</td>
                <td class="py-2 pr-4">{{ $d->name }}</td>
                <td class="py-2 pr-4">{{ optional($d->categoria)->name ?? '—' }}</td>
                <td class="py-2 pr-4">R$ {{ number_format($d->amount, 2, ',', '.') }}</td>
                <td class="py-2">
                  <form method="post" action="{{ route('demandas.destroy', $d) }}" onsubmit="return confirm('Desativar esta demanda?')">
                    @csrf @method('delete')
                    <button class="text-red-600 hover:underline">Desativar</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="py-3 text-gray-500">Nenhuma demanda encontrada.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="mt-3">
        {{ $demandas->links() }}
      </div>
    </section>
  </div>

  <div class="space-y-6">

    <section class="bg-white border rounded-lg p-4">
      <h2 class="font-semibold mb-3">Status do mês</h2>
      @php
        $badge = [
          'green'  => 'bg-green-100 text-green-800 border-green-200',
          'yellow' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
          'red'    => 'bg-red-100 text-red-800 border-red-200',
        ][$statusCor];
      @endphp
      <div class="rounded-md border px-4 py-3 {{ $badge }}">
        <div class="text-sm">Total do mês</div>
        <div class="text-2xl font-semibold">R$ {{ number_format($totalMes, 2, ',', '.') }}</div>
        <div class="mt-2 text-sm">Limite: R$ {{ number_format($limite, 2, ',', '.') }}</div>
      </div>

      <form method="post" action="{{ route('config.update') }}" class="mt-4 space-y-3" onsubmit="return confirm('Atualizar configuração?')">
        @csrf @method('PUT')
        <div>
          <label class="text-sm text-gray-600">Limite mensal ({{ $cfg->tipo_moeda }})</label>
          <input type="number" step="0.01" min="0" name="valor_max_total_mes" value="{{ $cfg->valor_max_total_mes }}" class="w-full border rounded px-3 py-2">
        </div>
        <div class="flex gap-3">
          <div class="grow">
            <label class="text-sm text-gray-600">Moeda base</label>
            <input type="text" name="tipo_moeda" maxlength="3" value="{{ $cfg->tipo_moeda }}" class="w-full border rounded px-3 py-2 uppercase">
          </div>
          <div class="grow">
            <label class="text-sm text-gray-600">Aviso (fração)</label>
            <input type="number" step="0.01" min="0" max="1" name="warn_threshold" value="{{ $cfg->warn_threshold }}" class="w-full border rounded px-3 py-2">
          </div>
        </div>
        <button class="px-4 py-2 bg-gray-900 text-white rounded">Salvar</button>
      </form>
    </section>

    <section class="bg-white border rounded-lg p-4">
      <h2 class="font-semibold mb-3">Nova demanda</h2>
      <form method="post" action="{{ route('demandas.store') }}" class="space-y-3">
        @csrf
        <div>
          <label class="text-sm text-gray-600">Nome</label>
          <input name="name" class="w-full border rounded px-3 py-2" required maxlength="120">
        </div>
        <div class="flex gap-3">
          <div class="grow">
            <label class="text-sm text-gray-600">Valor</label>
            <input type="number" step="0.01" min="0" name="amount" class="w-full border rounded px-3 py-2" required>
          </div>
          <div class="w-28">
            <label class="text-sm text-gray-600">Moeda</label>
            <input name="currency" value="BRL" maxlength="3" class="w-full border rounded px-3 py-2 uppercase">
          </div>
        </div>
        <div class="flex gap-3">
          <div class="grow">
            <label class="text-sm text-gray-600">Data</label>
            <input type="date" name="spent_at" class="w-full border rounded px-3 py-2" required>
          </div>
          <div class="grow">
            <label class="text-sm text-gray-600">Categoria</label>
            <select name="category_id" class="w-full border rounded px-3 py-2">
              <option value="">Sem categoria</option>
              @foreach($categorias as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <button class="px-4 py-2 bg-gray-900 text-white rounded">Adicionar</button>
      </form>
    </section>

    <section class="bg-white border rounded-lg p-4">
      <h2 class="font-semibold mb-3">Nova categoria</h2>
      <form method="post" action="{{ route('categorias.store') }}" class="space-y-3">
        @csrf
        <div>
          <label class="text-sm text-gray-600">Nome</label>
          <input name="name" class="w-full border rounded px-3 py-2" required maxlength="80">
        </div>
        <button class="px-4 py-2 bg-gray-900 text-white rounded">Criar</button>
      </form>
    </section>
  </div>
</div>
@endsection
