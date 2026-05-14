@extends('layouts.app')

@section('title', 'Inicio')

@section('content')

<section class="relative h-[650px] overflow-hidden">

    <img
        src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?q=80&w=1600&auto=format&fit=crop"
        class="w-full h-full object-cover"
    >

    <div class="absolute inset-0 bg-black/60 flex items-center">
        <div class="max-w-7xl mx-auto px-6 text-white">

            <span class="bg-orange-500 px-5 py-2 rounded-full font-bold">
                Cocina premium
            </span>

            <h1 class="mt-6 text-6xl md:text-7xl font-black leading-tight max-w-4xl">
                Equipa tu cocina con productos profesionales
            </h1>

            <p class="mt-6 text-2xl text-gray-200 max-w-2xl">
                Ollas, cuchillos, sartenes, accesorios y utensilios para hogar y negocio.
            </p>

            <a
                href="/productos"
                class="inline-block mt-10 bg-orange-500 hover:bg-orange-600 px-8 py-4 rounded-2xl text-xl font-black transition"
            >
                Ver productos
            </a>

        </div>
    </div>

</section>

<section class="max-w-7xl mx-auto px-6 py-20">

    <h2 class="text-5xl font-black text-gray-900 text-center">
        Categorías principales
    </h2>

    <div class="grid md:grid-cols-3 gap-8 mt-12">

        <a href="/productos" class="bg-white rounded-3xl shadow-xl p-8 hover:-translate-y-2 transition block">
            <h3 class="text-3xl font-black text-orange-500">Ollas</h3>
            <p class="mt-3 text-gray-500">Baterías, cazuelas y acero inoxidable.</p>
        </a>

        <a href="/productos" class="bg-white rounded-3xl shadow-xl p-8 hover:-translate-y-2 transition block">
            <h3 class="text-3xl font-black text-orange-500">Cuchillos</h3>
            <p class="mt-3 text-gray-500">Corte profesional para cocina diaria.</p>
        </a>

        <a href="/productos" class="bg-white rounded-3xl shadow-xl p-8 hover:-translate-y-2 transition block">
            <h3 class="text-3xl font-black text-orange-500">Sartenes</h3>
            <p class="mt-3 text-gray-500">Antiadherentes, resistentes y duraderos.</p>
        </a>

    </div>

</section>

@endsection
