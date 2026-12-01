@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-6">Panel de tickets</h1>
@if(session('success'))<div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>@endif
<div class="grid gap-4 sm:grid-cols-3 mb-6">
    @foreach(['pending' => 'Pendientes', 'in_progress' => 'En proceso', 'resolved' => 'Resueltos'] as $value => $label)
        <a href="{{ route('admin.tickets.index', ['status' => $value]) }}" class="bg-white p-4 rounded shadow hover:bg-slate-50"><p class="text-sm text-gray-600">{{ $label }}</p><p class="text-2xl font-bold">{{ $counts[$value] }}</p></a>
    @endforeach
</div>
<form method="GET" action="{{ route('admin.tickets.index') }}" class="flex items-center gap-3 mb-4">
    <label for="filter-status" class="font-medium">Filtrar por estado</label>
    <select id="filter-status" name="status" class="border rounded px-3 py-2">
        <option value="">Todos</option>
        @foreach(['pending' => 'Pendiente', 'in_progress' => 'En proceso', 'resolved' => 'Resuelto'] as $value => $label)<option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>@endforeach
    </select>
    <button class="bg-slate-700 hover:bg-slate-800 text-white px-4 py-2 rounded">Filtrar</button>
    @if($status)<a href="{{ route('admin.tickets.index') }}" class="text-blue-700 hover:underline">Quitar filtro</a>@endif
</form>
<div class="bg-white rounded shadow overflow-x-auto">
    @if($tickets->isEmpty())
        <p class="p-6 text-gray-600">No hay tickets registrados.</p>
    @else
        <table class="w-full text-left">
            <thead class="bg-slate-100"><tr><th class="p-3">Título</th><th class="p-3">Usuario</th><th class="p-3">Categoría</th><th class="p-3">Prioridad</th><th class="p-3">Descripción</th><th class="p-3">Estado</th><th class="p-3">Actualizar estado</th></tr></thead>
            <tbody>
                @foreach($tickets as $ticket)
                    <tr class="border-t align-top">
                        <td class="p-3">{{ $ticket->title }}</td><td class="p-3">{{ $ticket->user?->name ?? 'Usuario no disponible' }}<br><span class="text-xs text-gray-500">{{ $ticket->user?->email }}</span></td><td class="p-3">{{ ucfirst($ticket->category) }}</td><td class="p-3">{{ ucfirst($ticket->priority) }}</td><td class="p-3 whitespace-pre-line">{{ $ticket->description }}</td>
                        <td class="p-3">{{ ['pending' => 'Pendiente', 'in_progress' => 'En proceso', 'resolved' => 'Resuelto'][$ticket->status] ?? $ticket->status }}</td>
                        <td class="p-3"><form action="{{ route('admin.tickets.updateStatus', $ticket) }}" method="POST" class="flex gap-2">@csrf @method('PATCH')<select name="status" class="border rounded px-2 py-1" aria-label="Estado del ticket {{ $ticket->id }}">@foreach(['pending' => 'Pendiente', 'in_progress' => 'En proceso', 'resolved' => 'Resuelto'] as $value => $label)<option value="{{ $value }}" @selected($ticket->status === $value)>{{ $label }}</option>@endforeach</select><button class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">Guardar</button></form></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
