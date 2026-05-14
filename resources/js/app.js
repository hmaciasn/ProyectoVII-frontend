import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const contenedor = document.getElementById('productos');
    const buscador = document.getElementById('buscador');
    const contenedorCarrito = document.getElementById('carrito-items');
    const resumenCarrito = document.getElementById('carrito-resumen');

    function obtenerCarrito() {
        return JSON.parse(localStorage.getItem('carrito')) || [];
    }

    function guardarCarrito(carrito) {
        localStorage.setItem('carrito', JSON.stringify(carrito));
    }

    window.agregarAlCarrito = function (producto) {
        let carrito = obtenerCarrito();

        const existe = carrito.find(item => item.id === producto.id);

        if (existe) {
            existe.cantidad += 1;
        } else {
            carrito.push({
                id: producto.id,
                name: producto.name,
                price: Number(producto.price),
                image_url: producto.image_url,
                cantidad: 1
            });
        }

        guardarCarrito(carrito);
        alert('Producto agregado al carrito');
    };

    window.eliminarDelCarrito = function (id) {
        let carrito = obtenerCarrito().filter(item => item.id !== id);
        guardarCarrito(carrito);
        pintarCarrito();
    };

    window.cambiarCantidad = function (id, cambio) {
        let carrito = obtenerCarrito();

        const item = carrito.find(p => p.id === id);

        if (item) {
            item.cantidad += cambio;

            if (item.cantidad <= 0) {
                carrito = carrito.filter(p => p.id !== id);
            }
        }

        guardarCarrito(carrito);
        pintarCarrito();
    };

    async function cargarProductos(busqueda = '') {
        if (!contenedor) return;

        contenedor.innerHTML = `
            <div class="col-span-full text-center text-xl font-bold text-gray-500">
                Cargando productos...
            </div>
        `;

        try {
            const response = await fetch(`/productos-json?buscar=${encodeURIComponent(busqueda)}`);
            const productos = await response.json();

            contenedor.innerHTML = '';

            productos.forEach((p) => {
                let imagen = 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?q=80&w=1200&auto=format&fit=crop';

const nombre = p.name.toLowerCase();

if (nombre.includes('olla')) {
    imagen = 'https://images.unsplash.com/photo-1584990347449-a823c8b5b4f9?q=80&w=1200&auto=format&fit=crop';
}

else if (nombre.includes('cuchillo')) {
    imagen = 'https://images.unsplash.com/photo-1593618998160-e34014e67546?q=80&w=1200&auto=format&fit=crop';
}

else if (nombre.includes('sart')) {
    imagen = 'https://images.unsplash.com/photo-1626806787461-102c1bfaaea1?q=80&w=1200&auto=format&fit=crop';
}

else if (nombre.includes('tabla')) {
    imagen = 'https://images.unsplash.com/photo-1600565193348-f74bd3c7ccdf?q=80&w=1200&auto=format&fit=crop';
}

else if (nombre.includes('taza')) {
    imagen = 'https://images.unsplash.com/photo-1514228742587-6b1558fcf93a?q=80&w=1200&auto=format&fit=crop';
}

else if (nombre.includes('cafetera')) {
    imagen = 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=1200&auto=format&fit=crop';
}

else if (nombre.includes('licuadora')) {
    imagen = 'https://images.unsplash.com/photo-1570222094114-d054a817e56b?q=80&w=1200&auto=format&fit=crop';
}

else if (nombre.includes('plato')) {
    imagen = 'https://images.unsplash.com/photo-1547592180-85f173990554?q=80&w=1200&auto=format&fit=crop';
}

else if (nombre.includes('vaso')) {
    imagen = 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?q=80&w=1200&auto=format&fit=crop';
}

else if (nombre.includes('cocina')) {
    imagen = 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?q=80&w=1200&auto=format&fit=crop';
}

if (p.image_url) {
    imagen = `/storage/${p.image_url}`;
}

                contenedor.innerHTML += `
                    <div class="bg-white rounded-3xl overflow-hidden shadow-xl hover:shadow-2xl transition duration-300 hover:-translate-y-2">
                        <div class="relative">
                            <img src="${imagen}" class="w-full h-72 object-cover" alt="${p.name}">

                            <div class="absolute top-4 left-4 bg-orange-500 text-white px-4 py-2 rounded-full text-sm font-bold">
                                Disponible
                            </div>
                        </div>

                        <div class="p-6">
                            <h3 class="text-2xl font-black text-gray-900">${p.name}</h3>

                            <p class="text-gray-500 mt-3 min-h-[60px]">
                                ${p.description ?? ''}
                            </p>

                            <div class="flex items-center justify-between mt-6">
                                <div>
                                    <span class="text-3xl font-black text-orange-500">
                                        $${Number(p.price).toFixed(2)}
                                    </span>

                                    <p class="text-sm text-gray-400 mt-1">
                                        Stock: ${p.stock ?? 0}
                                    </p>
                                </div>

                                <button
                                    onclick='agregarAlCarrito(${JSON.stringify(p)})'
                                    class="bg-black hover:bg-orange-500 text-white px-5 py-3 rounded-2xl transition font-bold"
                                >
                                    Comprar
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });

        } catch (error) {
            console.error('Error cargando productos:', error);
        }
    }

    function pintarCarrito() {
        if (!contenedorCarrito || !resumenCarrito) return;

        const carrito = obtenerCarrito();

        contenedorCarrito.innerHTML = '';

        if (carrito.length === 0) {
            contenedorCarrito.innerHTML = `
                <div class="bg-white rounded-3xl shadow-xl p-10 text-center">
                    <h2 class="text-3xl font-black text-gray-900">Tu carrito está vacío</h2>
                    <p class="text-gray-500 mt-3">Agrega productos desde el catálogo.</p>
                    <a href="/productos" class="inline-block mt-6 bg-orange-500 text-white px-8 py-4 rounded-2xl font-bold">
                        Ver productos
                    </a>
                </div>
            `;

            resumenCarrito.innerHTML = `
                <p class="text-gray-500">Sin productos</p>
            `;

            return;
        }

        let subtotal = 0;

        carrito.forEach(item => {
            let imagen = 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?q=80&w=1200&auto=format&fit=crop';

const nombre = item.name.toLowerCase();

if (nombre.includes('olla')) {
    imagen = 'https://images.unsplash.com/photo-1584990347449-a823c8b5b4f9?q=80&w=1200&auto=format&fit=crop';
}

else if (nombre.includes('cuchillo')) {
    imagen = 'https://images.unsplash.com/photo-1593618998160-e34014e67546?q=80&w=1200&auto=format&fit=crop';
}

else if (nombre.includes('sart')) {
    imagen = 'https://images.unsplash.com/photo-1626806787461-102c1bfaaea1?q=80&w=1200&auto=format&fit=crop';
}

else if (nombre.includes('tabla')) {
    imagen = 'https://images.unsplash.com/photo-1600565193348-f74bd3c7ccdf?q=80&w=1200&auto=format&fit=crop';
}

else if (nombre.includes('taza')) {
    imagen = 'https://images.unsplash.com/photo-1514228742587-6b1558fcf93a?q=80&w=1200&auto=format&fit=crop';
}

else if (nombre.includes('cafetera')) {
    imagen = 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=1200&auto=format&fit=crop';
}

if (item.image_url) {
    imagen = `/storage/${item.image_url}`;
}
            const totalItem = item.price * item.cantidad;
            subtotal += totalItem;

            contenedorCarrito.innerHTML += `
                <div class="bg-white rounded-3xl shadow-xl p-6 flex flex-col md:flex-row gap-6 items-center">
                    <img src="${imagen}" class="w-full md:w-40 h-40 object-cover rounded-2xl">

                    <div class="flex-1">
                        <h3 class="text-3xl font-black text-gray-900">${item.name}</h3>
                        <p class="text-orange-500 font-black text-2xl mt-2">$${item.price.toFixed(2)}</p>

                        <div class="flex items-center gap-4 mt-6">
                            <button onclick="cambiarCantidad(${item.id}, -1)" class="bg-gray-200 px-4 py-2 rounded-xl font-black">-</button>
                            <span class="text-xl font-bold">${item.cantidad}</span>
                            <button onclick="cambiarCantidad(${item.id}, 1)" class="bg-gray-200 px-4 py-2 rounded-xl font-black">+</button>
                        </div>
                    </div>

                    <div class="text-right">
                        <p class="text-3xl font-black text-gray-900">$${totalItem.toFixed(2)}</p>

                        <button onclick="eliminarDelCarrito(${item.id})" class="mt-6 bg-red-500 hover:bg-red-600 text-white px-5 py-3 rounded-2xl font-bold">
                            Eliminar
                        </button>
                    </div>
                </div>
            `;
        });

        const envio = subtotal > 0 ? 199 : 0;
        const total = subtotal + envio;

        resumenCarrito.innerHTML = `
            <div class="flex justify-between text-lg">
                <span>Subtotal</span>
                <span>$${subtotal.toFixed(2)}</span>
            </div>

            <div class="flex justify-between text-lg mt-4">
                <span>Envío</span>
                <span>$${envio.toFixed(2)}</span>
            </div>

            <div class="border-t pt-5 mt-5 flex justify-between text-2xl font-black">
                <span>Total</span>
                <span class="text-orange-500">$${total.toFixed(2)}</span>
            </div>

            <button class="w-full mt-10 bg-orange-500 hover:bg-orange-600 text-white py-4 rounded-2xl text-xl font-black">
                Finalizar compra
            </button>
        `;
    }

    cargarProductos();
    pintarCarrito();

    if (buscador) {
        buscador.addEventListener('keyup', (e) => {
            cargarProductos(e.target.value);
        });
    }
});
