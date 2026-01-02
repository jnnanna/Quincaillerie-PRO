<!DOCTYPE html>
<html class="light" lang="fr">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Gestion des Produits - Quincaillerie</title>

        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Inter', sans-serif; }
            .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        </style>
    </head>
    <body class="bg-background-light dark:bg-background-dark font-display" style="--color-primary: 19 127 236; --color-background-light: 246 247 248; --color-background-dark: 16 25 34; --color-accent: 245 130 32;">
        <div class="relative flex min-h-screen w-full">
            <aside class="flex w-64 flex-col border-r border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-background-dark">
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-3">
                        <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="Company logo for Quincaillerie" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuC7FVxI-PrU3Xot726vWILVQ3JtETSAD8UIby-I8gfkcMjiv_p9KETusNo3Z5StAMmNt_e1kV9AGQP12ewEr0-wNTO59zOQUz28EMXFER3fbyAN4TGN_yXTEC1JK4XDUkxk2Z4R6T-Wtxihh82EoVxbXWzftv6c-BBvkZvojS1yU5zD3AzwMr3sdnbk0Gu6R_ZmB7BNt98dyAcVeyoRg2KAIxL5DrfgX1p2Df965Jh3qimWEEm-1y5GflzIgcKblImrDNr4k7-PmJY");'></div>
                        <div class="flex flex-col">
                            <h1 class="text-slate-900 dark:text-slate-100 text-base font-medium leading-normal">Quincaillerie</h1>
                            <p class="text-slate-500 dark:text-slate-400 text-sm font-normal leading-normal">Dakar, Sénégal</p>
                        </div>
                    </div>
                    <nav class="flex flex-col gap-2 mt-4">
                        <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800" href="{{ route('dashboard') }}">
                            <span class="material-symbols-outlined">dashboard</span>
                            <p class="text-sm font-medium leading-normal">Tableau de bord</p>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/10 text-primary dark:bg-primary/20" href="{{ route('produits.index') }}">
                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
                            <p class="text-sm font-medium leading-normal">Gestion des Produits</p>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800" href="{{ route('ventes.index') }}">
                            <span class="material-symbols-outlined">shopping_cart</span>
                            <p class="text-sm font-medium leading-normal">Ventes</p>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800" href="#">
                            <span class="material-symbols-outlined">bar_chart</span>
                            <p class="text-sm font-medium leading-normal">Rapports</p>
                        </a>
                    </nav>
                </div>
                <div class="mt-auto flex flex-col gap-1">
                    <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800" href="{{ route('profile.edit') }}">
                        <span class="material-symbols-outlined">settings</span>
                        <p class="text-sm font-medium leading-normal">Paramètres</p>
                    </a>
                    <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800" href="#">
                        <span class="material-symbols-outlined">help</span>
                        <p class="text-sm font-medium leading-normal">Aide</p>
                    </a>
                </div>
            </aside>

            <main class="flex-1 p-8">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
