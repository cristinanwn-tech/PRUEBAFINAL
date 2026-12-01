@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Mis tickets</h1>
    <a href="{{ route('tickets.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Crear ticket</a>
</div>
@if(session('success'))<div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>@endif
<div class="bg-white rounded shadow overflow-x-auto">
    @if($tickets->isEmpty())
        <p class="p-6 text-gray-600">Aún no tienes tickets.</p>
    @else
        <table class="w-full text-left">
            <thead class="bg-slate-100"><tr><th class="p-3">Título</th><th class="p-3">Categoría</th><th class="p-3">Prioridad</th><th class="p-3">Estado</th><th class="p-3">Creado</th><th class="p-3">Acciones</th></tr></thead>
            <tbody>
                @foreach($tickets as $ticket)
                    <tr class="border-t">
                        <td class="p-3">{{ $ticket->title }}</td>
                        <td class="p-3">{{ ucfirst($ticket->category) }}</td>
                        <td class="p-3">{{ ucfirst($ticket->priority) }}</td>
                        <td class="p-3">{{ ['pending' => 'Pendiente', 'in_progress' => 'En proceso', 'resolved' => 'Resuelto'][$ticket->status] ?? $ticket->status }}</td>
                        <td class="p-3">{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                        <td class="p-3"><a class="text-blue-700 hover:underline" href="{{ route('tickets.show', $ticket) }}">Ver</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
