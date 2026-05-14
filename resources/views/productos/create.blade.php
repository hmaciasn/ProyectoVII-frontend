@extends('layouts.app')

@section('title', 'Nuevo producto')

@section('content')

<section class="max-w-3xl mx-auto px-6 py-20">

    <h1 class="text-5xl font-black mb-10">Agregar producto</h1>

    <form action="/productos/guardar" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-3xl shadow-xl space-y-6">
        @csrf

        <input name="name" type="text" placeholder="Nombre" class="w-full border rounded-xl px-4 py-3" required>

        <textarea name="description" placeholder="Descripción" class="w-full border rounded-xl px-4 py-3"></textarea>

        <input name="price" type="number" step="0.01" placeholder="Precio" class="w-full border rounded-xl px-4 py-3" required>

        <input name="stock" type="number" placeholder="Stock" class="w-full border rounded-xl px-4 py-3" required>

        <input name="image" type="file" accept="image/*" class="w-full border rounded-xl px-4 py-3" required>

        <button class="bg-orange-500 text-white px-8 py-4 rounded-2xl font-black">
            Guardar producto
        </button>
    </form>

</section>

@endsection
