<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mx-auto">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 w-full max-w-2xl mx-auto">
                        <div class="mb-6">
                            <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100 text-center">Subir Archivos</h1>
                            <p class="text-gray-500  text-center mt-2">Sube tus archivos PDF y CSV</p>
                        </div>

                        <!-- Formulario Dropzone.js -->
                        <!-- La acción del formulario apunta a la ruta de subida, que crearemos después en el backend. -->
                        <form action="/upload" method="POST" enctype="multipart/form-data" id="upload-form"
                            class="dropzone" data-controller="dropzone">
                             @csrf
                            <!-- La clase `dropzone` inicializa automáticamente el plugin Dropzone.js. -->
                            <div class="dz-message" data-dz-message>
                                <div class="text-6xl text-gray-400 mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-16 h-16 mx-auto">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                                    </svg>
                                </div>
                                <p class="text-xl font-semibold">Arrastra y suelta tus archivos aquí o haz clic para
                                    seleccionarlos.</p>
                                <p class="text-sm text-gray-400 mt-1">(Solo se aceptan archivos PDF y CSV, con un tamaño
                                    máximo de 5MB)</p>
                            </div>
                        </form>

                        <!-- Contenedor para mostrar mensajes de error o éxito -->
                        <div id="messages" class="mt-4"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
