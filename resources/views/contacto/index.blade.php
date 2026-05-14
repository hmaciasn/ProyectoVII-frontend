@extends('layouts.app')

@section('title', 'Contacto')

@section('content')

<section class="bg-black text-white py-20">
    <div class="max-w-7xl mx-auto px-6">
        <h1 class="text-6xl font-black text-orange-500">Contacto</h1>
        <p class="mt-4 text-xl text-gray-300">
            Escríbenos para pedidos, cotizaciones o dudas.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-20">

    <div class="grid lg:grid-cols-2 gap-10">

        <div class="bg-white rounded-3xl shadow-xl p-8">

            <h2 class="text-3xl font-black text-gray-900">
                Envíanos un mensaje
            </h2>

            <form class="mt-8 space-y-5">

                <input
                    type="text"
                    placeholder="Nombre"
                    class="w-full border rounded-2xl px-5 py-4 outline-none focus:border-orange-500"
                >

                <input
                    type="email"
                    placeholder="Correo"
                    class="w-full border rounded-2xl px-5 py-4 outline-none focus:border-orange-500"
                >

                <textarea
                    placeholder="Mensaje"
                    rows="5"
                    class="w-full border rounded-2xl px-5 py-4 outline-none focus:border-orange-500"
                ></textarea>

                <button class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-4 rounded-2xl font-black">
                    Enviar mensaje
                </button>

            </form>

        </div>

        <div class="bg-black text-white rounded-3xl shadow-xl p-8">

            <h2 class="text-3xl font-black text-orange-500">
                Información
            </h2>

            <div class="mt-8 space-y-5 text-lg text-gray-300">

                <p><strong class="text-white">WhatsApp:</strong> 33 0000 0000</p>
                <p><strong class="text-white">Correo:</strong> contacto@kitchenstore.com</p>
                <p><strong class="text-white">Horario:</strong> Lunes a sábado, 9:00 a 18:00</p>
                <p><strong class="text-white">Ubicación:</strong> Guadalajara, Jalisco</p>

            </div>

        </div>

    </div>

</section>

@endsection
