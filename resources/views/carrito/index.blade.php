@extends('layouts.app')

@section('title', 'Carrito')

@section('content')

<section class="bg-black text-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <h1 class="text-6xl font-black text-orange-500">Carrito de compras</h1>
        <p class="mt-4 text-xl text-gray-300">
            Revisa tus productos antes de finalizar tu pedido.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-20">

    <div class="grid lg:grid-cols-3 gap-10">

        <div id="carrito-items" class="lg:col-span-2 space-y-6"></div>

        <div>
            <div class="bg-white rounded-3xl shadow-xl p-8 sticky top-28">

                <h2 class="text-3xl font-black text-gray-900">
                    Resumen
                </h2>

                <div id="carrito-resumen" class="mt-8 space-y-5"></div>

            </div>
        </div>

    </div>

</section>

@endsection
