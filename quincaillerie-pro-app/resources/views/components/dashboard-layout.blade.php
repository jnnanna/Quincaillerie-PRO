<!DOCTYPE html>
<html class="light" lang="fr">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Tableau de Bord - Quincaillerie Pro</title>

        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-display bg-background-light dark:bg-background-dark text-neutral-text dark:text-neutral-text-dark">
        <div class="flex min-h-screen" style="--color-primary: 0 90 156; --color-background-light: 244 246 248; --color-background-dark: 16 25 34; --color-success: 40 167 69; --color-warning: 255 193 7; --color-danger: 220 53 69; --color-neutral-text: 52 58 64; --color-neutral-text-dark: 229 231 235; --color-neutral-border: 229 231 235; --color-neutral-border-dark: 55 65 81;">
            <aside class="w-64 flex-shrink-0 bg-white dark:bg-background-dark border-r border-neutral-border dark:border-neutral-border-dark flex flex-col">
                <div class="p-4 flex flex-col justify-between h-full">
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-3 p-2">
                            <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="Logo de Quincaillerie Pro" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuB51ztyou4ZmX-39oQsCg5v1Ugppmf-5ccCWqVJYfFmfpsC_DciPYfU2sxGnnvwNv_cmojxyFxnsG5mrMMa4i0nZS5AYg-O7a1K_BoKPnYIuuhVaLsDuWSUjYGcx_KhgjHz_chmamqxbjlr-paje07y55g0MBWS2uQirJGl6reHbA3n0aS-KRfvwI7_1Y3CWcxGnfweRXZsDHxgWx40Sx1NLfXht5e9dfdYReWAZ2lzXckBvO_9LOcbt4Sg5GzXtAfwpmM4Oo9VYdY");'></div>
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
                                <span class="material-symbols-outlined">storefront</span>
                                <p class="text-sm font-medium leading-normal">Ventes</p>
                            </a>
                            <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800" href="#">
                                <span class="material-symbols-outlined">shopping_cart</span>
                                <p class="text-sm font-medium leading-normal">Achats</p>
                            </a>
                            <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800" href="#">
                                <span class="material-symbols-outlined">inventory_2</span>
                                <p class="text-sm font-medium leading-normal">Stock</p>
                            </a>
                            <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800" href="#">
                                <span class="material-symbols-outlined">assessment</span>
                                <p class="text-sm font-medium leading-normal">Rapports</p>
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
