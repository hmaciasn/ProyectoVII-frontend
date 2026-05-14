<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cocina Yeya')</title>

   @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">

    <!-- NAVBAR -->

    <header class="bg-black text-white sticky top-0 z-50 shadow-2xl">

        <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">

            <a href="/" class="text-3xl font-black text-orange-500">
                cocina yeya
            </a>

            <nav class="hidden md:flex items-center gap-8 text-lg font-semibold">

                <a href="/" class="hover:text-orange-400 transition">
                    Inicio
                </a>

                <a href="/productos" class="hover:text-orange-400 transition">
                    Productos
                </a>

                <a href="/categorias" class="hover:text-orange-400 transition">
                    Categorías
                </a>

                <a href="/carrito" class="hover:text-orange-400 transition">
                    Carrito
                </a>

                <a href="/contacto" class="hover:text-orange-400 transition">
                    Contacto
                </a>

            </nav>

           <div class="flex items-center gap-4">

    <input
        id="buscador"
        type="text"
        placeholder="Buscar productos..."
        class="bg-white text-black px-4 py-2 rounded-xl outline-none w-60"
    >

    <a
        href="/carrito"
        class="bg-orange-500 hover:bg-orange-600 px-5 py-3 rounded-xl font-bold transition"
    >
        Carrito
    </a>
    @auth
    @if(auth()->user()->is_admin)

        <a
            href="/productos/crear"
            class="bg-orange-500 hover:bg-orange-600 px-5 py-3 rounded-xl font-bold transition"
        >
            Nuevo producto
        </a>

    @endif
@endauth

    @guest
        <a
            href="/login"
            class="bg-white text-black hover:bg-gray-200 px-5 py-3 rounded-xl font-bold transition"
        >
            Login
        </a>
    @endguest

    @auth
        <form action="/logout" method="POST">
            @csrf

            <button
                type="submit"
                class="bg-red-500 hover:bg-red-600 text-white px-5 py-3 rounded-xl font-bold transition"
            >
                Cerrar sesión
            </button>
        </form>
    @endauth

</div>

        </div>

    </header>

    <main>
        @yield('content')
    </main>

</body>
</html>
