<!DOCTYPE html>
<html class="light" lang="fr">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Gestion des Ventes - Quincaillerie Pro</title>

        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        </style>
    </head>
    <body class="font-display bg-background-light dark:bg-background-dark text-text-main dark:text-gray-200" style="--color-primary: 0 90 156; --color-secondary: 40 167 69; --color-background-light: 248 249 250; --color-background-dark: 16 25 34; --color-border-color: 222 226 230; --color-text-main: 51 51 51; --color-status-paid: 40 167 69; --color-status-partial: 245 130 32; --color-status-unpaid: 220 53 69;">
        <div class="flex h-screen">
            <aside class="w-64 flex-shrink-0 bg-white dark:bg-gray-900 border-r border-border-color dark:border-gray-700 flex flex-col">
                <div class="flex items-center gap-3 p-4 border-b border-border-color dark:border-gray-700 h-16">
                    <div class="size-8 text-primary">
                        <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                            <path d="M39.5563 34.1455V13.8546C39.5563 15.708 36.8773 17.3437 32.7927 18.3189C30.2914 18.916 27.263 19.2655 24 19.2655C20.737 19.2655 17.7086 18.916 15.2073 18.3189C11.1227 17.3437 8.44365 15.708 8.44365 13.8546V34.1455C8.44365 35.9988 11.1227 37.6346 15.2073 38.6098C17.7086 39.2069 20.737 39.5564 24 39.5564C27.263 39.5564 30.2914 39.2069 32.7927 38.6098C36.8773 37.6346 39.5563 35.9988 39.5563 34.1455Z" fill="currentColor"></path>
                            <path clip-rule="evenodd" d="M10.4485 13.8519C10.4749 13.9271 10.6203 14.246 11.379 14.7361C12.298 15.3298 13.7492 15.9145 15.6717 16.3735C18.0007 16.9296 20.8712 17.2655 24 17.2655C27.1288 17.2655 29.9993 16.9296 32.3283 16.3735C34.2508 15.9145 35.702 15.3298 36.621 14.7361C37.3796 14.246 37.5251 13.9271 37.5515 13.8519C37.5287 13.7876 37.4333 13.5973 37.0635 13.2931C36.5266 12.8516 35.6288 12.3647 34.343 11.9175C31.79 11.0295 28.1333 10.4437 24 10.4437C19.8667 10.4437 16.2099 11.0295 13.657 11.9175C12.3712 12.3647 11.4734 12.8516 10.9365 13.2931C10.5667 13.5973 10.4713 13.7876 10.4485 13.8519ZM37.5563 18.7877C36.3176 19.3925 34.8502 19.8839 33.2571 20.2642C30.5836 20.9025 27.3973 21.2655 24 21.2655C20.6027 21.2655 17.4164 20.9025 14.7429 20.2642C13.1498 19.8839 11.6824 19.3925 10.4436 18.7877V34.1275C10.4515 34.1545 10.5427 34.4867 11.379 35.027C12.298 35.6207 13.7492 36.2054 15.6717 36.6644C18.0007 37.2205 20.8712 37.5564 24 37.5564C27.1288 37.5564 29.9993 37.2205 32.3283 36.6644C34.2508 36.2054 35.702 35.6207 36.621 35.027C37.4573 34.4867 37.5485 34.1546 37.5563 34.1275V18.7877ZM41.5563 13.8546V34.1455C41.5563 36.1078 40.158 37.5042 38.7915 38.3869C37.3498 39.3182 35.4192 40.0389 33.2571 40.5551C30.5836 41.1934 27.3973 41.5564 24 41.5564C20.6027 41.5564 17.4164 41.1934 14.7429 40.5551C12.5808 40.0389 10.6502 39.3182 9.20848 38.3869C7.84205 37.5042 6.44365 36.1078 6.44365 34.1455L6.44365 13.8546C6.44365 12.2684 7.37223 11.0454 8.39581 10.2036C9.43325 9.3505 10.8137 8.67141 12.343 8.13948C15.4203 7.06909 19.5418 6.44366 24 6.44366C28.4582 6.44366 32.5797 7.06909 35.657 8.13948C37.1863 8.67141 38.5667 9.3505 39.6042 10.2036C40.6278 11.0454 41.5563 12.2684 41.5563 13.8546Z" fill="currentColor" fill-rule="evenodd"></path>
                        </svg>
                    </div>
                    <h1 class="text-lg font-bold text-gray-800 dark:text-white">Quincaillerie Pro</h1>
                </div>
                <div class="flex-1 p-4">
                    <nav class="flex flex-col gap-2">
                        <a class="flex items-center gap-3 px-3 py-2 rounded text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800" href="{{ route('dashboard') }}">
                            <span class="material-symbols-outlined text-gray-500 dark:text-gray-400">dashboard</span>
                            <span class="text-sm font-medium">Tableau de Bord</span>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 text-primary dark:bg-primary/30 dark:text-white" href="{{ route('ventes.index') }}">
                            <span class="material-symbols-outlined text-primary dark:text-white" style="font-variation-settings: 'FILL' 1;">receipt_long</span>
                            <span class="text-sm font-bold">Ventes</span>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 rounded text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800" href="{{ route('produits.index') }}">
                            <span class="material-symbols-outlined text-gray-500 dark:text-gray-400">inventory_2</span>
                            <span class="text-sm font-medium">Produits</span>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 rounded text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800" href="{{ route('clients.index') }}">
                            <span class="material-symbols-outlined text-gray-500 dark:text-gray-400">group</span>
                            <span class="text-sm font-medium">Clients</span>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 rounded text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800" href="#">
                            <span class="material-symbols-outlined text-gray-500 dark:text-gray-400">bar_chart</span>
                            <span class="text-sm font-medium">Rapports</span>
                        </a>
                    </nav>
                </div>
                <div class="p-4 border-t border-border-color dark:border-gray-700">
                    <nav class="flex flex-col gap-1">
                        <a class="flex items-center gap-3 px-3 py-2 rounded text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800" href="{{ route('profile.edit') }}">
                            <span class="material-symbols-outlined text-gray-500 dark:text-gray-400">settings</span>
                            <span class="text-sm font-medium">Paramètres</span>
                        </a>
                        <a class="flex items-center gap-3 px-3 py-2 rounded text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800" href="#">
                            <span class="material-symbols-outlined text-gray-500 dark:text-gray-400">help_outline</span>
                            <span class="text-sm font-medium">Aide</span>
                        </a>
                    </nav>
                </div>
            </aside>

            <div class="flex-1 flex flex-col overflow-hidden">
                <header class="flex items-center justify-between h-16 px-6 bg-white dark:bg-gray-900 border-b border-border-color dark:border-gray-700 flex-shrink-0">
                    <div class="flex items-center"></div>
                    <div class="flex items-center gap-4">
                        <button class="flex items-center justify-center size-10 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-600 dark:text-gray-300">
                            <span class="material-symbols-outlined">notifications</span>
                        </button>
                        <div class="rounded-full size-10 bg-primary/10 text-primary flex items-center justify-center font-bold">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                    </div>
                </header>

                <main class="flex-1 overflow-y-auto p-6 lg:p-8">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
