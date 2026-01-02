<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Quincaillerie Pro') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-display bg-background-light dark:bg-background-dark text-neutral-text dark:text-neutral-text-dark">
        <div class="flex min-h-screen">
            <aside class="w-64 flex-shrink-0 bg-white dark:bg-background-dark border-r border-neutral-border dark:border-neutral-border-dark flex flex-col">
                <div class="p-4 flex flex-col justify-between h-full">
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-3 p-2">
                            <div class="bg-primary rounded-lg p-2 text-white flex items-center justify-center">
                                <span class="material-symbols-outlined">hardware</span>
                            </div>
                            <div class="flex flex-col">
                                <h1 class="text-neutral-text dark:text-neutral-text-dark text-base font-semibold leading-normal">Quincaillerie Pro</h1>
                                <p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Gestion d'entreprise</p>
                            </div>
                        </div>

                        <nav class="flex flex-col gap-2 mt-4">
                            <a class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-primary/10 text-primary dark:bg-primary/20' : 'hover:bg-gray-100 dark:hover:bg-gray-800' }}" href="{{ route('dashboard') }}">
                                <span class="material-symbols-outlined">dashboard</span>
                                <p class="text-sm font-medium leading-normal">Tableau de Bord</p>
                            </a>
                            <a class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('ventes.*') ? 'bg-primary/10 text-primary dark:bg-primary/20' : 'hover:bg-gray-100 dark:hover:bg-gray-800' }}" href="{{ route('ventes.index') }}">
                                <span class="material-symbols-outlined">receipt_long</span>
                                <p class="text-sm font-medium leading-normal">Ventes</p>
                            </a>
                            <a class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('produits.*') ? 'bg-primary/10 text-primary dark:bg-primary/20' : 'hover:bg-gray-100 dark:hover:bg-gray-800' }}" href="{{ route('produits.index') }}">
                                <span class="material-symbols-outlined">inventory_2</span>
                                <p class="text-sm font-medium leading-normal">Produits</p>
                            </a>
                            <a class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('categories.*') ? 'bg-primary/10 text-primary dark:bg-primary/20' : 'hover:bg-gray-100 dark:hover:bg-gray-800' }}" href="{{ route('categories.index') }}">
                                <span class="material-symbols-outlined">sell</span>
                                <p class="text-sm font-medium leading-normal">Catégories</p>
                            </a>
                            <a class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('clients.*') ? 'bg-primary/10 text-primary dark:bg-primary/20' : 'hover:bg-gray-100 dark:hover:bg-gray-800' }}" href="{{ route('clients.index') }}">
                                <span class="material-symbols-outlined">groups</span>
                                <p class="text-sm font-medium leading-normal">Clients</p>
                            </a>
                            <a class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('fournisseurs.*') ? 'bg-primary/10 text-primary dark:bg-primary/20' : 'hover:bg-gray-100 dark:hover:bg-gray-800' }}" href="{{ route('fournisseurs.index') }}">
                                <span class="material-symbols-outlined">group</span>
                                <p class="text-sm font-medium leading-normal">Fournisseurs</p>
                            </a>
                        </nav>
                    </div>

                    <div class="flex flex-col gap-1">
                        <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800" href="{{ route('profile.edit') }}">
                            <span class="material-symbols-outlined">settings</span>
                            <p class="text-sm font-medium leading-normal">Paramètres</p>
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 text-left">
                                <span class="material-symbols-outlined">logout</span>
                                <p class="text-sm font-medium leading-normal">Déconnexion</p>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <main class="flex-1 p-6 lg:p-8 overflow-y-auto">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
