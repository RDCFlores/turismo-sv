<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $lugar['titulo'] }} | Turismo El Salvador</title>

   <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto h-16 px-6 flex items-center justify-between">

            <a href="{{ route('lugares.index') }}" class="text-2xl font-bold text-teal-700">
                Turismo SV
            </a>

            <a href="{{ route('lugares.index') }}"
                class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2 rounded-lg transition font-medium">
                ← Volver al catálogo
            </a>

        </div>
    </nav>

    <!-- Hero -->
    <section class="relative">

        <img src="{{ $lugar['imagen'] }}"
            class="w-full h-[500px] object-cover"
            alt="{{ $lugar['titulo'] }}">

        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent"></div>

        <div class="absolute bottom-12 left-1/2 -translate-x-1/2 w-full max-w-7xl px-6">

            <div class="flex flex-wrap gap-3 mb-5">

                <span class="bg-white/90 text-teal-700 px-4 py-2 rounded-full font-semibold text-sm">
                    📍 {{ $lugar['departamento'] }}
                </span>

                <span class="bg-white/90 text-blue-700 px-4 py-2 rounded-full font-semibold text-sm">
                    🏷️ {{ $lugar['categoria'] }}
                </span>

                <span class="bg-white/90 text-orange-700 px-4 py-2 rounded-full font-semibold text-sm">
                    🌤️ {{ $lugar['clima'] }}
                </span>

            </div>

            <h1 class="text-5xl font-extrabold text-white">
                {{ $lugar['titulo'] }}
            </h1>

        </div>

    </section>

    <!-- Contenido -->
    <main class="max-w-7xl mx-auto px-6 py-12 flex-grow">

        <div class="grid lg:grid-cols-3 gap-10">

            <!-- Información -->
            <div class="lg:col-span-2 space-y-8">

                <div class="bg-white rounded-2xl shadow-lg p-8">

                    <h2 class="text-2xl font-bold text-gray-800 mb-4">
                        Acerca del destino
                    </h2>

                    <p class="text-gray-600 leading-8 text-lg">
                        {{ $lugar['descripcion'] }}
                    </p>

                </div>

                <div class="grid md:grid-cols-2 gap-6">

                    <div class="bg-white rounded-2xl shadow-lg p-6">

                        <div class="text-4xl mb-3">
                            💵
                        </div>

                        <h3 class="text-xl font-bold mb-3">
                            Precios
                        </h3>

                        <p class="text-gray-600 leading-7">
                            {{ $lugar['precios'] }}
                        </p>

                    </div>

                    <div class="bg-white rounded-2xl shadow-lg p-6">

                        <div class="text-4xl mb-3">
                            🎯
                        </div>

                        <h3 class="text-xl font-bold mb-3">
                            Actividades
                        </h3>

                        <p class="text-gray-600 leading-7">
                            {{ $lugar['actividades'] }}
                        </p>

                    </div>

                </div>

            </div>

            <!-- Formulario -->
            <aside>

                <div class="bg-white rounded-2xl shadow-xl p-8 sticky top-24">

                    <h2 class="text-2xl font-bold text-gray-800 mb-2">
                        Solicitar información
                    </h2>

                    <p class="text-gray-500 text-sm mb-6">
                        Completa el formulario y nos pondremos en contacto contigo.
                    </p>

                    @if(session('exito'))

                        <div class="mb-6 bg-green-100 border border-green-300 text-green-700 p-4 rounded-lg">

                            {{ session('exito') }}

                        </div>

                    @endif

                    <form action="{{ route('contacto.send') }}" method="POST" class="space-y-5">

                        @csrf

                        <div>

                            <label class="block text-sm font-semibold mb-2">
                                Nombre
                            </label>

                            <input
                                type="text"
                                name="nombre"
                                required
                                class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-teal-500 outline-none"
                                placeholder="Tu nombre">

                        </div>

                        <div>

                            <label class="block text-sm font-semibold mb-2">
                                Correo electrónico
                            </label>

                            <input
                                type="email"
                                name="email"
                                required
                                class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-teal-500 outline-none"
                                placeholder="correo@ejemplo.com">

                        </div>

                        <div>

                            <label class="block text-sm font-semibold mb-2">
                                Consulta
                            </label>

                            <textarea
                                name="mensaje"
                                rows="5"
                                required
                                class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-teal-500 outline-none"
                                placeholder="Escribe tu consulta sobre {{ $lugar['titulo'] }}"></textarea>

                        </div>

                        <button
                            class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-3 rounded-xl transition">

                            Enviar consulta

                        </button>

                    </form>

                </div>

            </aside>

        </div>

        <!-- Volver -->
        <div class="text-center mt-12">

            <a href="{{ route('lugares.index') }}"
                class="inline-flex items-center gap-2 bg-gray-800 hover:bg-black text-white px-8 py-3 rounded-full transition">

                ← Regresar al catálogo

            </a>

        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 mt-16">

        <div class="max-w-7xl mx-auto px-6 py-10">

            <div class="grid md:grid-cols-3 gap-10">

                <div>

                    <h3 class="text-xl font-bold text-white mb-3">
                        Turismo El Salvador
                    </h3>

                    <p class="text-sm text-gray-400">
                        Explora los mejores destinos turísticos de nuestro país.
                    </p>

                </div>

                <div>

                    <h3 class="text-white font-bold mb-3">
                        Navegación
                    </h3>

                    <ul class="space-y-2 text-sm">

                        <li>
                            <a href="{{ route('lugares.index') }}" class="hover:text-white">
                                Inicio
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('lugares.index') }}" class="hover:text-white">
                                Catálogo
                            </a>
                        </li>

                    </ul>

                </div>

                <div>

                    <h3 class="text-white font-bold mb-3">
                        Información
                    </h3>

                    <p class="text-sm text-gray-400">
                        Proyecto desarrollado con Laravel utilizando un archivo JSON como fuente de datos.
                    </p>

                </div>

            </div>

            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-sm text-gray-500">

                © {{ date('Y') }} Turismo El Salvador.

            </div>

        </div>

    </footer>

</body>

</html>