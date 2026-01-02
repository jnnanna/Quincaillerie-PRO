<!DOCTYPE html>
<html class="light" lang="fr">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Gestion des Fournisseurs</title>

        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        </style>
    </head>
    <body class="font-display bg-background-light dark:bg-background-dark" style="--color-primary: 19 127 236; --color-background-light: 246 247 248; --color-background-dark: 16 25 34;">
        <div class="relative flex min-h-screen w-full">
            <aside class="flex flex-col w-64 bg-white dark:bg-background-dark dark:border-r dark:border-slate-800 p-4 shrink-0">
                <div class="flex flex-col gap-4">
                    <div class="flex gap-3 items-center">
                        <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="Logo de l'entreprise Quincaillerie Pro" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAU51JeW_4WLLM3mCnQ8jEapNrwotfkmgAdHP-kg5C2ODjL538voXldoTWM5d1C-AI_zbMUw1EY7Ba2fatMCro62y4FSy_8246RP737ZHBPhuL6ThnaESqyvWUd31V9DPWFFhOnBiyhx9bRuhay9q6DSblFkr45R9TM-_RNKx_9YRDZVhG94YOfcYCh7uJi-xyCHw7cuvGVWPErUNuaAbaGrkGv1Gz1rgumwlZWrd1nOvgl2M3I8Q-MPX-SKBbOTI2LGsZ4NDqW9sw");'></div>
                        <div class="flex flex-col">
                            <h1 class="text-slate-900 dark:text-slate-200 text-base font-medium leading-normal">Quincaillerie Pro</h1>
                            <p class="text-slate-500 dark:text-slate-400 text-sm font-normal leading-normal">Gestion d'entreprise</p>
                        </div>
                    </div>
                    <nav class="flex flex-col gap-2 mt-4">
                        <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800" href="{{ route('dashboard') }}">
                            <span class="material-symbols-outlined">dashboard</span>
                            <p class="text-sm font-medium leading-normal">Tableau de bord</p>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800" href="{{ route('produits.index') }}">
                            <span class="material-symbols-outlined">inventory_2</span>
                            <p class="text-sm font-medium leading-normal">Inventaire</p>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800" href="{{ route('ventes.index') }}">
                            <span class="material-symbols-outlined">storefront</span>
                            <p class="text-sm font-medium leading-normal">Ventes</p>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/10 text-primary dark:bg-primary/20 dark:text-white" href="{{ route('fournisseurs.index') }}">
                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">group</span>
                            <p class="text-sm font-medium leading-normal">Fournisseurs</p>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800" href="#">
                            <span class="material-symbols-outlined">bar_chart</span>
                            <p class="text-sm font-medium leading-normal">Rapports</p>
                        </a>
                    </nav>
                </div>
                <div class="mt-auto flex flex-col gap-1">
                    <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800" href="{{ route('profile.edit') }}">
                        <span class="material-symbols-outlined">settings</span>
                        <p class="text-sm font-medium leading-normal">Paramètres</p>
                    </a>
                    <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800" href="#">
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
