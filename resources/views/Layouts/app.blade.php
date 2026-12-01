<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soporte Técnico - IESTPFFAA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    @auth
    <nav class="bg-slate-800 text-white px-6 py-4 flex justify-between items-center shadow">
        <div class="font-bold text-lg">
            Sistema de Soporte Técnico
            <span class="ml-2 text-xs bg-slate-600 px-2 py-1 rounded uppercase">{{ Auth::user()->role }}</span>
        </div>
        <div class="flex items-center space-x-4 text-sm">
            <span>Hola, <strong>{{ Auth::user()->name }}</strong></span>
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.tickets.index') }}" class="hover:underline">Panel Admin</a>
            @else
                <a href="{{ route('tickets.index') }}" class="hover:underline">Mis Tickets</a>
            @endif
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded">Cerrar sesión</button>
            </form>
        </div>
    </nav>
    @endauth

    <main class="max-w-6xl mx-auto py-8 px-4">
        @yield('content')
    </main>
</body>
</html>