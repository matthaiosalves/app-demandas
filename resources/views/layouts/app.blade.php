<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>{{ $title ?? 'Demandas' }}</title>

  <!-- Tailwind via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: { extend: {} }
    }
  </script>
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
  <header class="border-b bg-white">
    <div class="mx-auto max-w-6xl px-4 py-4 flex items-center justify-between">
      <h1 class="font-semibold text-xl">Demandas</h1>
      <nav class="text-sm text-gray-600">Dashboard</nav>
    </div>
  </header>

  <main class="mx-auto max-w-6xl px-4 py-6">
    @if (session('ok'))
      <div class="mb-4 rounded-md bg-green-50 border border-green-200 text-green-800 px-4 py-2">
        {{ session('ok') }}
      </div>
    @endif
    @if ($errors->any())
      <div class="mb-4 rounded-md bg-red-50 border border-red-200 text-red-800 px-4 py-2">
        <ul class="list-disc list-inside">
          @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{ $slot ?? '' }}
    @yield('content')
  </main>
</body>
</html>
