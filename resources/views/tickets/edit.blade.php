@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-6">Editar ticket</h1>
    @if($errors->any())<div class="bg-red-100 text-red-700 p-3 rounded mb-4">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <form action="{{ route('tickets.update', $ticket) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div><label for="title" class="block font-medium">Título</label><input id="title" name="title" value="{{ old('title', $ticket->title) }}" maxlength="255" required class="w-full border rounded px-3 py-2"></div>
        <div><label for="description" class="block font-medium">Descripción</label><textarea id="description" name="description" rows="6" maxlength="10000" required class="w-full border rounded px-3 py-2">{{ old('description', $ticket->description) }}</textarea></div>
        <div><label for="category" class="block font-medium">Categoría</label><select id="category" name="category" required class="w-full border rounded px-3 py-2">@foreach(['hardware' => 'Hardware', 'software' => 'Software', 'red' => 'Red', 'otros' => 'Otros'] as $value => $label)<option value="{{ $value }}" @selected(old('category', $ticket->category) === $value)>{{ $label }}</option>@endforeach</select></div>
        <div><label for="priority" class="block font-medium">Prioridad</label><select id="priority" name="priority" required class="w-full border rounded px-3 py-2">@foreach(['baja' => 'Baja', 'media' => 'Media', 'alta' => 'Alta'] as $value => $label)<option value="{{ $value }}" @selected(old('priority', $ticket->priority) === $value)>{{ $label }}</option>@endforeach</select></div>
        <div class="flex gap-3"><button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Guardar cambios</button><a href="{{ route('tickets.show', $ticket) }}" class="px-4 py-2 rounded border">Cancelar</a></div>
    </form>
</div>
@endsection
