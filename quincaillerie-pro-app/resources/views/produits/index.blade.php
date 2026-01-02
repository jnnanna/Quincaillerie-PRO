<x-produits-layout>
    <div class="mx-auto max-w-7xl">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="text-slate-900 dark:text-slate-50 text-3xl font-black leading-tight tracking-tight">Gestion des Produits</h1>
                <p class="text-slate-600 dark:text-slate-400 text-base font-normal leading-normal">Ajoutez, modifiez et supprimez des produits de votre inventaire.</p>
            </div>
            <button class="flex min-w-[84px] cursor-pointer items-center justify-center gap-2 overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-wide shadow-sm hover:bg-primary/90">
                <span class="material-symbols-outlined">add</span>
                <span class="truncate">Ajouter un Produit</span>
            </button>
        </div>

        <div class="mt-8 flex flex-wrap items-center gap-4">
            <div class="flex-grow">
                <label class="flex flex-col w-full">
                    <div class="flex w-full flex-1 items-stretch rounded-lg h-10">
                        <div class="text-slate-500 dark:text-slate-400 flex border border-r-0 border-slate-200 dark:border-slate-700 bg-white dark:bg-background-dark items-center justify-center pl-3 rounded-l-lg">
                            <span class="material-symbols-outlined">search</span>
                        </div>
                        <input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-r-lg text-slate-900 dark:text-slate-100 focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-slate-200 dark:border-slate-700 bg-white dark:bg-background-dark h-full placeholder:text-slate-500 dark:placeholder:text-slate-400 pl-2 text-sm font-normal leading-normal" placeholder="Rechercher par nom ou code produit..." value="" />
                    </div>
                </label>
            </div>

            <div class="flex gap-3">
                <button class="flex h-10 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-white dark:bg-slate-800 dark:border-slate-700 border border-slate-200 px-4 hover:bg-slate-50 dark:hover:bg-slate-700">
                    <p class="text-slate-700 dark:text-slate-200 text-sm font-medium leading-normal">Catégorie</p>
                    <span class="material-symbols-outlined text-slate-500 dark:text-slate-400">expand_more</span>
                </button>
                <button class="flex h-10 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-white dark:bg-slate-800 dark:border-slate-700 border border-slate-200 px-4 hover:bg-slate-50 dark:hover:bg-slate-700">
                    <p class="text-slate-700 dark:text-slate-200 text-sm font-medium leading-normal">Fournisseur</p>
                    <span class="material-symbols-outlined text-slate-500 dark:text-slate-400">expand_more</span>
                </button>
            </div>
        </div>

        <div class="mt-6 flow-root">
            <div class="overflow-x-auto">
                <div class="inline-block min-w-full align-middle">
                    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
                            <thead class="bg-slate-50 dark:bg-slate-800/50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400" scope="col">Nom du Produit</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400" scope="col">Prix d'Achat (XOF)</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400" scope="col">Prix de Vente (XOF)</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400" scope="col">Stock</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400" scope="col">Seuil d'Alerte</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400" scope="col">Catégorie</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400" scope="col">Fournisseur</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400" scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                                <tr>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm font-medium text-slate-900 dark:text-slate-100">Marteau</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600 dark:text-slate-400">3,500</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600 dark:text-slate-400">5,000</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm">
                                        <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900/40 dark:text-green-300">
                                            <span class="mr-1.5 h-2 w-2 rounded-full bg-green-500"></span>
                                            En stock (50)
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600 dark:text-slate-400">10</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600 dark:text-slate-400">Outils manuels</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600 dark:text-slate-400">Brico Distribution</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-2">
                                            <button class="p-1 text-slate-500 hover:text-primary dark:text-slate-400 dark:hover:text-primary"><span class="material-symbols-outlined text-base">edit</span></button>
                                            <button class="p-1 text-slate-500 hover:text-red-600 dark:text-slate-400 dark:hover:text-red-500"><span class="material-symbols-outlined text-base">delete</span></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm font-medium text-slate-900 dark:text-slate-100">Tournevis cruciforme</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600 dark:text-slate-400">1,500</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600 dark:text-slate-400">2,500</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm">
                                        <span class="inline-flex items-center rounded-full bg-accent/20 px-2.5 py-0.5 text-xs font-medium text-accent dark:bg-accent/30 dark:text-accent/80">
                                            <span class="mr-1.5 h-2 w-2 rounded-full bg-accent"></span>
                                            Stock faible (12)
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600 dark:text-slate-400">15</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600 dark:text-slate-400">Outils manuels</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600 dark:text-slate-400">SEN Outillage</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-2">
                                            <button class="p-1 text-slate-500 hover:text-primary dark:text-slate-400 dark:hover:text-primary"><span class="material-symbols-outlined text-base">edit</span></button>
                                            <button class="p-1 text-slate-500 hover:text-red-600 dark:text-slate-400 dark:hover:text-red-500"><span class="material-symbols-outlined text-base">delete</span></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm font-medium text-slate-900 dark:text-slate-100">Peinture blanche 10L</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600 dark:text-slate-400">12,000</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600 dark:text-slate-400">15,000</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm">
                                        <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800 dark:bg-red-900/40 dark:text-red-300">
                                            <span class="mr-1.5 h-2 w-2 rounded-full bg-red-500"></span>
                                            Rupture de stock (0)
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600 dark:text-slate-400">5</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600 dark:text-slate-400">Peinture</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-slate-600 dark:text-slate-400">Seigneurie</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-2">
                                            <button class="p-1 text-slate-500 hover:text-primary dark:text-slate-400 dark:hover:text-primary"><span class="material-symbols-outlined text-base">edit</span></button>
                                            <button class="p-1 text-slate-500 hover:text-red-600 dark:text-slate-400 dark:hover:text-red-500"><span class="material-symbols-outlined text-base">delete</span></button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <nav aria-label="Pagination" class="mt-6 flex items-center justify-between border-t border-slate-200 px-2 py-3 dark:border-slate-800">
            <div class="hidden sm:block">
                <p class="text-sm text-slate-600 dark:text-slate-400">
                    Affiche <span class="font-medium">1</span> à <span class="font-medium">5</span> sur <span class="font-medium">25</span> résultats
                </p>
            </div>
            <div class="flex flex-1 justify-between sm:justify-end">
                <a class="relative inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700" href="#">Précédent</a>
                <a class="relative ml-3 inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700" href="#">Suivant</a>
            </div>
        </nav>
    </div>
</x-produits-layout>
