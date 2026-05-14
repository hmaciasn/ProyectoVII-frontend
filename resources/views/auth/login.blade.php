@extends('layouts.app')

@section('title', 'Login')

@section('content')

<section class="max-w-md mx-auto px-6 py-20">

    <h1 class="text-5xl font-black mb-10">Iniciar sesión</h1>
    <h2>Usuario: cliente@test.com <br> Contraseña: cliente123</h2>

    <form action="/login" method="POST" class="bg-white p-8 rounded-3xl shadow-xl space-y-6">
        @csrf

        <input name="email" type="email" placeholder="Correo" class="w-full border rounded-xl px-4 py-3" required>

        <input name="password" type="password" placeholder="Contraseña" class="w-full border rounded-xl px-4 py-3" required>

        <button class="w-full bg-orange-500 text-white py-4 rounded-2xl font-black">
            Entrar
        </button>
    </form>

</section>

@endsection
