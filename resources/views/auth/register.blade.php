@extends('layouts.app')
@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow mt-10">
    <h2 class="text-2xl font-bold mb-6 text-center">Registro de Usuario</h2>
    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            @foreach($errors->all() as $error) <p>{{ $error }}</p> @endforeach
        </div>
    @endif
    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium">Nombre completo</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2 mt-1" required>
        </div>
        <div>
            <label class="block text-sm font-medium">Correo electrónico</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2 mt-1" required>
        </div>
        <div>
            <label class="block text-sm font-medium">Contraseña (mín. 6 caracteres)</label>
            <input type="password" name="password" class="w-full border rounded px-3 py-2 mt-1" required>
        </div>
        <div>
            <label class="block text-sm font-medium">Confirmar contraseña</label>
            <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2 mt-1" required>
        </div>
        <button type="submit" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">Registrarme</button>
    </form>
    <p class="text-sm text-center mt-4">
        ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Inicia sesión</a>
    </p>
</div>
@endsection