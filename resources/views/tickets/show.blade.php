@extends('layouts.app')
@section('content')
@if(session('success'))<div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>@endif
<div class="bg-white p-6 rounded shadow">
    <div class="flex justify-between items-start gap-4 mb-5"><div><h1 class="text-2xl font-bold">{{ $ticket->title }}</h1><p class="text-sm text-gray-500 mt-1">{{ $ticket->created_at->format('d/m/Y H:i') }}</p></div><span class="bg-slate-100 px-3 py-1 rounded">{{ ['pending' => 'Pendiente', 'in_progress' => 'En proceso', 'resolved' => 'Resuelto'][$ticket->status] ?? $ticket->status }}</span></div>
    <dl class="grid gap-3 sm:grid-cols-2 mb-5"><div><dt class="font-semibold">Categoría</dt><dd>{{ ucfirst($ticket->category) }}</dd></div><div><dt class="font-semibold">Prioridad</dt><dd>{{ ucfirst($ticket->priority) }}</dd></div></dl>
    <div class="whitespace-pre-line">{{ $ticket->description }}</div>
    <div class="flex items-center gap-3 mt-8">
        <a href="{{ route('tickets.edit', $ticket) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Editar</a>
        <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('¿Eliminar este ticket?')">@csrf @method('DELETE')<button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">Eliminar</button></form>
        <a href="{{ route('tickets.index') }}" class="px-4 py-2 rounded border">Volver</a>
    </div>
</div>
@endsection
