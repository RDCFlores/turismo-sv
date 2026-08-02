<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Turismo El Salvador</title>

     <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">

            <a href="/" class="text-2xl font-bold text-teal-700">
                Turismo SV
            </a>

            <div class="space-x-6 hidden md:flex">
                <a href="/" class="text-gray-700 hover:text-teal-600 font-medium">
                    Inicio
                </a>

                <a href="#destinos" class="text-gray-700 hover:text-teal-600 font-medium">
                    Destinos
                </a>
            </div>

        </div>
    </nav>

    <!-- Hero -->
    <header class="relative">

        <img
            src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1800&q=80"
            class="h-[450px] w-full object-cover"
            alt="Turismo">

        <div class="absolute inset-0 bg-black/50"></div>

        <div class="absolute inset-0 flex flex-col justify-center items-center text-center px-4">

            <h1 class="text-5xl md:text-6xl font-extrabold text-white">
                Descubre El Salvador
            </h1>

            <p class="mt-5 text-xl text-gray-200 max-w-2xl">
                Playas, volcanes, lagos, pueblos y experiencias únicas en un solo lugar.
            </p>

            <a href="#destinos"
               class="mt-8 bg-teal-600 hover:bg-teal-700 text-white px-8 py-3 rounded-full font-semibold shadow-lg transition">
                Explorar destinos
            </a>

        </div>

    </header>

    <!-- Contenido -->
    <main id="destinos" class="max-w-7xl mx-auto px-6 py-14 flex-grow w-full">

        <div class="text-center mb-12">

            <h2 class="text-4xl font-bold text-gray-800">
                Destinos Turísticos
            </h2>

            <p class="text-gray-500 mt-3">
                Encuentra el lugar perfecto para tu próxima aventura.
            </p>

        </div>

        @if(count($lugares))

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">

                @foreach($lugares as $lugar)

                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">

                        <img
                            src="{{ $lugar['imagen'] }}"
                            alt="{{ $lugar['titulo'] }}"
                            class="h-56 w-full object-cover">

                        <div class="p-5">

                            <div class="flex justify-between items-center mb-3">

                                <span class="bg-teal-100 text-teal-700 text-xs font-bold px-3 py-1 rounded-full">
                                    {{ $lugar['categoria'] }}
                                </span>

                                <span class="text-sm text-gray-500">
                                    📍 {{ $lugar['departamento'] }}
                                </span>

                            </div>

                            <h3 class="text-xl font-bold text-gray-800 mb-3">
                                {{ $lugar['titulo'] }}
                            </h3>

                            <p class="text-gray-600 text-sm mb-5 line-clamp-3">
                                {{ $lugar['descripcion'] }}
                            </p>

                            <div class="border-t pt-4">

                                <p class="text-sm text-gray-500 mb-4">
                                    💰 {{ \Illuminate\Support\Str::limit($lugar['precios'],40) }}
                                </p>

                                <a
                                    href="{{ route('lugares.show',$lugar['id']) }}"
                                    class="block w-full text-center bg-teal-600 hover:bg-teal-700 text-white py-3 rounded-xl font-semibold transition">

                                    Ver información

                                </a>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="bg-white rounded-xl shadow-lg p-16 text-center">

                <h3 class="text-2xl font-bold text-gray-700">
                    No hay destinos disponibles
                </h3>

                <p class="text-gray-500 mt-3">
                    El archivo JSON no contiene información.
                </p>

            </div>

        @endif

    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 mt-16">

        <div class="max-w-7xl mx-auto px-6 py-10">

            <div class="grid md:grid-cols-3 gap-10">

                <div>

                    <h3 class="font-bold text-xl text-white mb-3">
                        Turismo El Salvador
                    </h3>

                    <p class="text-sm text-gray-400">
                        Descubre playas, volcanes, lagos y pueblos con encanto.
                    </p>

                </div>

                <div>

                    <h3 class="font-bold text-white mb-3">
                        Navegación
                    </h3>

                    <ul class="space-y-2 text-sm">

                        <li><a href="/" class="hover:text-white">Inicio</a></li>
                        <li><a href="#destinos" class="hover:text-white">Destinos</a></li>

                    </ul>

                </div>

                <div>

                    <h3 class="font-bold text-white mb-3">
                        Proyecto Laravel MVC
                    </h3>

                    <p class="text-sm text-gray-400">
                        Catálogo turístico desarrollado con Laravel utilizando datos provenientes de un archivo JSON.
                    </p>

                </div>

            </div>

            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-sm text-gray-500">

                © {{ date('Y') }} Turismo El Salvador. Todos los derechos reservados.

            </div>

        </div>

    </footer>

</body>
</html>