<x-categories-layout>
    <div class="w-full max-w-7xl mx-auto">
        <header class="flex flex-wrap justify-between items-center gap-4 mb-6">
            <h1 class="text-neutral-text dark:text-white text-3xl font-bold leading-tight">Gestion des Catégories de Produits</h1>
            <button class="flex items-center justify-center gap-2 min-w-[84px] cursor-pointer overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary/90 transition-colors">
                <span class="material-symbols-outlined">add_circle</span>
                <span class="truncate">Ajouter une catégorie</span>
            </button>
        </header>

        <div class="mb-6">
            <div class="relative">
                <div class="text-neutral-text/60 dark:text-white/50 absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <span class="material-symbols-outlined">search</span>
                </div>
                <input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-neutral-text dark:text-white bg-white dark:bg-background-dark/80 focus:outline-none focus:ring-2 focus:ring-primary border border-neutral-border dark:border-white/20 h-12 placeholder:text-neutral-text/60 dark:placeholder:text-white/50 pl-10 pr-4 text-base font-normal leading-normal" placeholder="Rechercher par nom..." type="text" />
            </div>
        </div>

        <div class="overflow-hidden rounded-lg border border-neutral-border dark:border-white/10 bg-white dark:bg-background-dark">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-white/5">
                        <tr>
                            <th class="px-6 py-4 text-left text-neutral-text dark:text-white/80 text-xs font-bold uppercase tracking-wider">Nom de la catégorie</th>
                            <th class="px-6 py-4 text-left text-neutral-text dark:text-white/80 text-xs font-bold uppercase tracking-wider">Nombre de produits</th>
                            <th class="px-6 py-4 text-right text-neutral-text dark:text-white/80 text-xs font-bold uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-border dark:divide-white/10">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-neutral-text dark:text-white">Outillage</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-text/80 dark:text-white/70">25 produits</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-4">
                                    <button aria-label="Modifier" class="text-primary hover:text-primary/80 transition-colors">
                                        <span class="material-symbols-outlined">edit</span>
                                    </button>
                                    <button aria-label="Supprimer" class="text-danger hover:text-danger/80 transition-colors">
                                        <span class="material-symbols-outlined">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-neutral-text dark:text-white">Peinture</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-text/80 dark:text-white/70">18 produits</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-4">
                                    <button aria-label="Modifier" class="text-primary hover:text-primary/80 transition-colors">
                                        <span class="material-symbols-outlined">edit</span>
                                    </button>
                                    <button aria-label="Supprimer" class="text-danger hover:text-danger/80 transition-colors">
                                        <span class="material-symbols-outlined">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-neutral-text dark:text-white">Plomberie</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-text/80 dark:text-white/70">32 produits</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-4">
                                    <button aria-label="Modifier" class="text-primary hover:text-primary/80 transition-colors">
                                        <span class="material-symbols-outlined">edit</span>
                                    </button>
                                    <button aria-label="Supprimer" class="text-danger hover:text-danger/80 transition-colors">
                                        <span class="material-symbols-outlined">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-categories-layout>
