<!DOCTYPE html>
<html class="light" lang="fr">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Gestion des Catégories de Produits</title>

        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; font-size: 20px; }
        </style>
    </head>
    <body class="bg-background-light dark:bg-background-dark font-display text-neutral-text dark:text-white/90" style="--color-primary: 19 127 236; --color-background-light: 246 247 248; --color-background-dark: 16 25 34; --color-custom-blue: 0 90 156; --color-custom-yellow: 253 184 19; --color-custom-red: 220 53 69; --color-neutral-bg: 245 245 245; --color-neutral-border: 224 224 224; --color-neutral-text: 51 51 51;">
        <div class="flex min-h-screen">
            <aside class="w-64 flex-shrink-0 bg-white dark:bg-background-dark border-r border-neutral-border dark:border-white/10">
                <div class="flex h-full flex-col justify-between p-4">
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-3 p-2">
                            <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="Logo de Quincaillerie Pro" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuD6srrS8azGv1X7JCzkXRXDBbRNZDakXVuQU2jao4vvUzxNirrSDZtJXcu9JUuq7J8gDq1pF8zxq1GDzphcCQ-SmnjmsqwHgy51-3jgSPo0Gsv47oHAntE5PhYjQask9QfQ85usL27VecrqunQIN6cTMXpoxtgbVXR-GAXvyIX-4LeDnorfPIvWyVn0hdZxaAqh2RtKkUpP7JE6QOMt86-RXGUYs7SUepljn7eLLLs8tLKA9i0vC9XXfwufUBdukAuBrNZamURminM');"></div>
                            <div class="flex flex-col">
                                <h1 class="text-neutral-text dark:text-white text-base font-bold leading-normal">Quincaillerie Pro</h1>
                                <p class="text-neutral-text/70 dark:text-white/60 text-sm font-normal leading-normal">Gestion</p>
                            </div>
                        </div>
                        <nav class="flex flex-col gap-2 mt-4">
                            <a class="flex items-center gap-3 px-3 py-2 text-neutral-text/80 dark:text-white/70 hover:bg-primary/10 dark:hover:bg-primary/20 rounded-lg" href="{{ route('dashboard') }}">
                                <span class="material-symbols-outlined">dashboard</span>
                                <p class="text-sm font-medium leading-normal">Tableau de bord</p>
                            </a>
                            <a class="flex items-center gap-3 px-3 py-2 text-neutral-text/80 dark:text-white/70 hover:bg-primary/10 dark:hover:bg-primary/20 rounded-lg" href="{{ route('produits.index') }}">
                                <span class="material-symbols-outlined">inventory_2</span>
                                <p class="text-sm font-medium leading-normal">Produits</p>
                            </a>
                            <a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/10 dark:bg-primary/20 text-custom-blue dark:text-primary" href="{{ route('categories.index') }}">
                                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">sell</span>
                                <p class="text-sm font-bold leading-normal">Catégories</p>
                            </a>
                            <a class="flex items-center gap-3 px-3 py-2 text-neutral-text/80 dark:text-white/70 hover:bg-primary/10 dark:hover:bg-primary/20 rounded-lg" href="{{ route('ventes.index') }}">
                                <span class="material-symbols-outlined">shopping_cart</span>
                                <p class="text-sm font-medium leading-normal">Commandes</p>
                            </a>
                        </nav>
                    </div>
                    <div class="flex flex-col gap-1">
                        <a class="flex items-center gap-3 px-3 py-2 text-neutral-text/80 dark:text-white/70 hover:bg-primary/10 dark:hover:bg-primary/20 rounded-lg" href="{{ route('profile.edit') }}">
                            <span class="material-symbols-outlined">settings</span>
                            <p class="text-sm font-medium leading-normal">Paramètres</p>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 text-neutral-text/80 dark:text-white/70 hover:bg-primary/10 dark:hover:bg-primary/20 rounded-lg text-left">
                                <span class="material-symbols-outlined">logout</span>
                                <p class="text-sm font-medium leading-normal">Déconnexion</p>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <main class="flex-1 p-8">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
