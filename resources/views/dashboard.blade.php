@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
  <div class="md:col-span-2 space-y-6">

    {{-- Filtros --}}
    <section class="bg-white border rounded-lg p-4">
      <div class="flex items-center justify-between mb-3">
        <h2 class="font-semibold">Filtros</h2>

        <div class="flex gap-2">
          <button id="open-demanda-modal" type="button" class="px-3 py-2 text-sm bg-gray-900 text-white rounded">+ Nova demanda</button>
          <button id="open-cat-modal" type="button" class="px-3 py-2 text-sm bg-gray-900 text-white rounded">+ Nova categoria</button>
        </div>
      </div>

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

    {{-- Demandas --}}
    <section class="bg-white border rounded-lg p-4">
      <div class="flex items-center justify-between mb-3">
        <h2 class="font-semibold">Demandas</h2>
      </div>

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
          
          <input type="hidden" name="valor_max_total_mes" value="{{ number_format($cfg->valor_max_total_mes, 2, '.', '') }}">
          <input type="text"
                 inputmode="numeric"
                 data-money-mask
                 data-target="valor_max_total_mes"
                 value="{{ number_format($cfg->valor_max_total_mes, 2, ',', '.') }}"
                 class="w-full border rounded px-3 py-2"
                 placeholder="R$ 0,00">
        </div>
        <div class="flex gap-3">
          <div class="grow">
            <label class="text-sm text-gray-600">Moeda base</label>
            <input type="text" value="{{ $cfg->tipo_moeda }}" class="w-full border rounded px-3 py-2 uppercase bg-gray-100 text-gray-500 cursor-not-allowed" disabled>
            <input type="hidden" name="tipo_moeda" value="{{ $cfg->tipo_moeda }}">
          </div>
          <div class="grow">
            <label class="text-sm text-gray-600">Aviso (fração)</label>
            <input type="number" step="0.01" min="0" max="1" name="warn_threshold" value="{{ $cfg->warn_threshold }}" class="w-full border rounded px-3 py-2">
          </div>
        </div>
        <button class="px-4 py-2 bg-gray-900 text-white rounded">Salvar</button>
      </form>
    </section>

  </div>
</div>

@php $bagCategoria = $errors->getBag('categoria'); @endphp
<dialog id="modal-categoria" class="rounded-xl p-0 w-full max-w-md backdrop:bg-black/40">
  <form method="dialog" class="hidden"></form>
  <div class="bg-white rounded-xl border overflow-hidden">
    <div class="px-4 py-3 border-b flex items-center justify-between">
      <h3 class="font-semibold">Nova categoria</h3>
      <button type="button" class="text-gray-500 hover:text-gray-800" data-close="modal-categoria">&times;</button>
    </div>

    <div class="p-4 space-y-3">
      {{-- Alertas --}}
      @if(session('ok_categoria'))
        <div class="rounded-md border border-green-200 bg-green-50 text-green-800 px-3 py-2 text-sm">
          {{ session('ok_categoria') }}
        </div>
      @endif

      @if($bagCategoria->any())
        <div class="rounded-md border border-red-200 bg-red-50 text-red-800 px-3 py-2 text-sm">
          @foreach($bagCategoria->all() as $m)
            <div>{{ $m }}</div>
          @endforeach
        </div>
      @endif

      <form method="post" action="{{ route('categorias.store') }}" class="space-y-3">
        @csrf
        <div>
          <label class="text-sm text-gray-600">Nome</label>
          <input name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2" required maxlength="80" autofocus>
        </div>

        <div class="flex items-center justify-end gap-2 pt-1">
          <button type="button" class="px-3 py-2 border rounded" data-close="modal-categoria">Cancelar</button>
          <button class="px-4 py-2 bg-gray-900 text-white rounded">Criar</button>
        </div>
      </form>
    </div>
  </div>
</dialog>

@php $bagDemanda = $errors->getBag('demanda'); @endphp
<dialog id="modal-demanda" class="rounded-xl p-0 w-full max-w-2xl backdrop:bg-black/40">
  <form method="dialog" class="hidden"></form>
  <div class="bg-white rounded-xl border overflow-hidden">
    <div class="px-4 py-3 border-b flex items-center justify-between">
      <h3 class="font-semibold">Nova demanda</h3>
      <button type="button" class="text-gray-500 hover:text-gray-800" data-close="modal-demanda">&times;</button>
    </div>

    <div class="p-4 space-y-3">
      {{-- Alertas --}}
      @if(session('ok_demanda'))
        <div class="rounded-md border border-green-200 bg-green-50 text-green-800 px-3 py-2 text-sm">
          {{ session('ok_demanda') }}
        </div>
      @endif

      @if($bagDemanda->any())
        <div class="rounded-md border border-red-200 bg-red-50 text-red-800 px-3 py-2 text-sm">
          @foreach($bagDemanda->all() as $m)
            <div>{{ $m }}</div>
          @endforeach
        </div>
      @endif

      <form method="post" action="{{ route('demandas.store') }}" class="space-y-3">
        @csrf
        <div>
          <label class="text-sm text-gray-600">Nome</label>
          <input name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2" required maxlength="120">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
          <div>
            <label class="text-sm text-gray-600">Valor</label>
            <input type="hidden" name="amount" value="{{ old('amount', '') }}">
            <input type="text"
                   inputmode="numeric"
                   data-money-mask
                   data-target="amount"
                   value="{{ old('amount') ? number_format((float)str_replace(',', '.', preg_replace('/\./', '', old('amount'))), 2, ',', '.') : '' }}"
                   class="w-full border rounded px-3 py-2"
                   placeholder="R$ 0,00"
                   required>
          </div>
          <div>
            <label class="text-sm text-gray-600">Moeda</label>
            <input value="{{ $cfg->tipo_moeda }}" class="w-full border rounded px-3 py-2 uppercase bg-gray-100 text-gray-500 cursor-not-allowed" disabled>
            <input type="hidden" name="currency" value="{{ $cfg->tipo_moeda }}">
          </div>
          <div>
            <label class="text-sm text-gray-600">Data</label>
            <input type="date" name="spent_at" value="{{ old('spent_at') }}" class="w-full border rounded px-3 py-2" required>
          </div>
        </div>

        <div>
          <label class="text-sm text-gray-600">Categoria</label>
          <select name="category_id" class="w-full border rounded px-3 py-2" required>
            <option value="" disabled @selected(!old('category_id'))>— selecione uma categoria —</option>
            @foreach($categorias as $c)
              <option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ $c->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="flex items-center justify-end gap-2 pt-1">
          <button type="button" class="px-3 py-2 border rounded" data-close="modal-demanda">Cancelar</button>
          <button class="px-4 py-2 bg-gray-900 text-white rounded">Adicionar</button>
        </div>
      </form>
    </div>
  </div>
</dialog>

<script>
  function bindDialogTriggers({ openIds = [], dialogId, closeAttr = 'data-close' }) {
    const dialog = document.getElementById(dialogId);
    if (!dialog) return;

    const open = () => (dialog.showModal ? dialog.showModal() : dialog.setAttribute('open', ''));
    const close = () => (dialog.close ? dialog.close() : dialog.removeAttribute('open'));

    openIds.forEach(id => document.getElementById(id)?.addEventListener('click', open));
    dialog.querySelectorAll(`[${closeAttr}]`).forEach(btn => btn.addEventListener('click', close)); // <- corrigido
    dialog.addEventListener('click', (e) => { 
      if (e.target === dialog) close(); 
    });

    return { open, close, dialog };
  }

  const cat = bindDialogTriggers({ openIds: ['open-cat-modal','open-cat-modal-2'], dialogId: 'modal-categoria' });
  const dem = bindDialogTriggers({ openIds: ['open-demanda-modal','open-demanda-modal-2'], dialogId: 'modal-demanda' });

  document.addEventListener('DOMContentLoaded', () => {
    const hasOkCategoria   = @json(session()->has('ok_categoria'));
    const hasErrCategoria  = @json($bagCategoria->any());
    const hasOkDemanda     = @json(session()->has('ok_demanda'));
    const hasErrDemanda    = @json($bagDemanda->any());

    if ((hasOkCategoria || hasErrCategoria) && cat?.open)  cat.open();
    if ((hasOkDemanda  || hasErrDemanda)  && dem?.open)    dem.open();
  });

  document.addEventListener('DOMContentLoaded', () => {
    const demandaForm = document.querySelector('#modal-demanda form[action*="demandas"]');
    demandaForm?.addEventListener('submit', (e) => {
      const select = demandaForm.querySelector('select[name="category_id"]');
      if (!select.value) {
        e.preventDefault();
        alert('Você precisa selecionar uma categoria antes de adicionar a demanda.');
        select.focus();
      }
    });
  });
</script>

<script src="{{ asset('js/inputMask.js') }}"></script>
@endsection
