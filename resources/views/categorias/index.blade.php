@extends('layouts.app')

@section('title', 'Categorías')

@section('content')

<section class="bg-black text-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <h1 class="text-6xl font-black text-orange-500">Categorías</h1>
        <p class="mt-4 text-xl text-gray-300">
            Encuentra productos por tipo de uso.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-20">

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">

        <a href="/productos" class="bg-white rounded-3xl shadow-xl overflow-hidden hover:-translate-y-2 transition">
            <img src="https://images.unsplash.com/photo-1584990347449-a823c8b5b4f9?q=80&w=1200&auto=format&fit=crop" class="h-64 w-full object-cover">
            <div class="p-6">
                <h2 class="text-3xl font-black text-gray-900">Ollas</h2>
                <p class="text-gray-500 mt-3">Baterías y cazuelas.</p>
            </div>
        </a>

        <a href="/productos" class="bg-white rounded-3xl shadow-xl overflow-hidden hover:-translate-y-2 transition">
            <img src="https://images.unsplash.com/photo-1593618998160-e34014e67546?q=80&w=1200&auto=format&fit=crop" class="h-64 w-full object-cover">
            <div class="p-6">
                <h2 class="text-3xl font-black text-gray-900">Cuchillos</h2>
                <p class="text-gray-500 mt-3">Chef, corte y precisión.</p>
            </div>
        </a>

        <a href="/productos" class="bg-white rounded-3xl shadow-xl overflow-hidden hover:-translate-y-2 transition">
            <img src="https://images.unsplash.com/photo-1626806787461-102c1bfaaea1?q=80&w=1200&auto=format&fit=crop" class="h-64 w-full object-cover">
            <div class="p-6">
                <h2 class="text-3xl font-black text-gray-900">Sartenes</h2>
                <p class="text-gray-500 mt-3">Antiadherentes y resistentes.</p>
            </div>
        </a>

        <a href="/productos" class="bg-white rounded-3xl shadow-xl overflow-hidden hover:-translate-y-2 transition">
            <img src="https://images.unsplash.com/photo-1600565193348-f74bd3c7ccdf?q=80&w=1200&auto=format&fit=crop" class="h-64 w-full object-cover">
            <div class="p-6">
                <h2 class="text-3xl font-black text-gray-900">Accesorios</h2>
                <p class="text-gray-500 mt-3">Tablas, pinzas y utensilios.</p>
            </div>
        </a>

    </div>

</section>

@endsection
