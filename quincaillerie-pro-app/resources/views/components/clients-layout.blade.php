<!DOCTYPE html>
<html class="light" lang="fr">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Gestion des Clients - Quincaillerie Pro</title>

        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        </style>
    </head>
    <body class="font-display bg-background-light dark:bg-background-dark text-text-light dark:text-text-dark" style="--color-primary: 242 153 74; --color-background-light: 248 249 250; --color-background-dark: 16 25 34; --color-neutral-light: 255 255 255; --color-neutral-dark: 24 36 49; --color-text-light: 52 58 64; --color-text-dark: 225 231 240; --color-text-muted-light: 108 117 125; --color-text-muted-dark: 157 165 179; --color-border-light: 222 226 230; --color-border-dark: 42 59 77; --color-accent-blue: 0 123 255;">
        <div class="flex min-h-screen">
            <aside class="w-64 flex-shrink-0 bg-neutral-light dark:bg-neutral-dark border-r border-border-light dark:border-border-dark p-4 flex flex-col justify-between">
                <div class="flex flex-col gap-8">
                    <div class="flex items-center gap-3 px-2">
                        <div class="bg-primary rounded-lg p-2 text-white flex items-center justify-center">
                            <span class="material-symbols-outlined !text-2xl">hardware</span>
                        </div>
                        <div class="flex flex-col">
                            <h1 class="text-text-light dark:text-text-dark text-base font-bold leading-normal">Quincaillerie Pro</h1>
                            <p class="text-text-muted-light dark:text-text-muted-dark text-sm font-normal leading-normal">Gestion d'entreprise</p>
                        </div>
                    </div>
                    <nav class="flex flex-col gap-2">
                        <a class="flex items-center gap-3 px-3 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-primary/10 hover:text-primary rounded-lg" href="{{ route('dashboard') }}">
                            <span class="material-symbols-outlined">dashboard</span>
                            <p class="text-sm font-medium leading-normal">Tableau de bord</p>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 text-primary" href="{{ route('clients.index') }}">
                            <span class="material-symbols-outlined">groups</span>
                            <p class="text-sm font-medium leading-normal">Gestion des Clients</p>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-primary/10 hover:text-primary rounded-lg" href="{{ route('produits.index') }}">
                            <span class="material-symbols-outlined">inventory_2</span>
                            <p class="text-sm font-medium leading-normal">Inventaire</p>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-primary/10 hover:text-primary rounded-lg" href="{{ route('ventes.index') }}">
                            <span class="material-symbols-outlined">receipt_long</span>
                            <p class="text-sm font-medium leading-normal">Ventes</p>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-primary/10 hover:text-primary rounded-lg" href="#">
                            <span class="material-symbols-outlined">pie_chart</span>
                            <p class="text-sm font-medium leading-normal">Rapports</p>
                        </a>
                    </nav>
                </div>
                <div class="flex flex-col gap-1">
                    <a class="flex items-center gap-3 px-3 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-primary/10 hover:text-primary rounded-lg" href="{{ route('profile.edit') }}">
                        <span class="material-symbols-outlined">settings</span>
                        <p class="text-sm font-medium leading-normal">Paramètres</p>
                    </a>
                    <a class="flex items-center gap-3 px-3 py-2 text-text-muted-light dark:text-text-muted-dark hover:bg-primary/10 hover:text-primary rounded-lg" href="#">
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
