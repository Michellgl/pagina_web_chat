<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Mensajería Empresarial') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex bg-gray-50">
            
            <div class="hidden lg:flex lg:w-1/2 bg-slate-900 justify-center items-center p-12 relative overflow-hidden">
                <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-indigo-600 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
                <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
                
                <div class="relative z-10 text-white max-w-lg">
                    <h1 class="text-5xl font-extrabold tracking-tight mb-6">Conecta a tu equipo.</h1>
                    <p class="text-lg text-slate-300 mb-8">Una plataforma de comunicación segura, rápida y diseñada para el flujo de trabajo moderno. Olvídate del desorden y comunícate en tiempo real.</p>
                </div>
            </div>

            <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-6 sm:p-12">
                <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
                    <div class="lg:hidden mb-8 text-center">
                        <h2 class="text-3xl font-bold text-slate-900">App Mensajería</h2>
                    </div>

                    {{ $slot }}
                </div>
            </div>

        </div>
    </body>
</html>