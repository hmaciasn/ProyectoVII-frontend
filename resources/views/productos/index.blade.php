@extends('layouts.app')

@section('title', 'Productos')

@section('content')

<!-- HERO -->

<section class="relative h-[550px] overflow-hidden">

    <img
        src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?q=80&w=1600&auto=format&fit=crop"
        class="w-full h-full object-cover"
    >

    <div class="absolute inset-0 bg-black/60 flex items-center">

        <div class="max-w-7xl mx-auto px-6 text-white">

            <div class="max-w-3xl">

                <span class="bg-orange-500 px-5 py-2 rounded-full font-bold">
                    Cocina Profesional
                </span>

                <h1 class="mt-6 text-6xl font-black leading-tight">
                    Todo para tu cocina moderna
                </h1>

                <p class="mt-6 text-2xl text-gray-200">
                    Ollas, cuchillos, sartenes y accesorios premium.
                </p>

                <a
                    href="#productos"
                    class="inline-block mt-10 bg-orange-500 hover:bg-orange-600 px-8 py-4 rounded-2xl text-xl font-black transition"
                >
                    Ver catálogo
                </a>

            </div>

        </div>

    </div>

</section>

<!-- PRODUCTOS -->

<section class="max-w-7xl mx-auto px-6 py-20">

    <div class="flex items-center justify-between mb-12">

        <div>

            <h2 class="text-5xl font-black text-gray-900">
                Productos destacados
            </h2>

            <p class="mt-4 text-xl text-gray-500">
                Equipamiento premium para cocina
            </p>

        </div>

    </div>

    <div
        id="productos"
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8"
    ></div>

</section>

@endsection
