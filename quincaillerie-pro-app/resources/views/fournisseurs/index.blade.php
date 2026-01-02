<x-fournisseurs-layout>
    <div class="w-full max-w-7xl mx-auto">
        <header class="flex flex-wrap justify-between items-center gap-4 mb-6">
            <div class="flex flex-col">
                <h1 class="text-slate-900 dark:text-white text-3xl font-bold tracking-tight">Gestion des Fournisseurs</h1>
                <p class="text-slate-500 dark:text-slate-400 text-base font-normal leading-normal mt-1">Ajoutez, modifiez et consultez les informations de vos fournisseurs.</p>
            </div>
            <button class="flex items-center justify-center gap-2 rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold shadow-sm hover:bg-primary/90">
                <span class="material-symbols-outlined text-base">add</span>
                <span class="truncate">Ajouter un Fournisseur</span>
            </button>
        </header>

        <div class="flex flex-col md:flex-row gap-4 mb-6">
            <div class="flex-1">
                <label class="flex flex-col w-full">
                    <div class="flex w-full flex-1 items-stretch rounded-lg h-10">
                        <div class="text-slate-500 dark:text-slate-400 flex bg-white dark:bg-slate-800 items-center justify-center pl-3 rounded-l-lg border border-r-0 border-slate-300 dark:border-slate-700">
                            <span class="material-symbols-outlined">search</span>
                        </div>
                        <input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-slate-900 dark:text-slate-200 focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 h-full placeholder:text-slate-500 dark:placeholder:text-slate-400 px-4 rounded-l-none border-l-0 pl-2 text-sm font-normal" placeholder="Rechercher par nom, téléphone..." />
                    </div>
                </label>
            </div>
            <button class="flex items-center justify-center gap-2 rounded-lg h-10 px-4 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-sm font-medium border border-slate-300 dark:border-slate-700 shadow-sm hover:bg-slate-50 dark:hover:bg-slate-700">
                <span class="material-symbols-outlined text-base">filter_list</span>
                <span>Filtres</span>
            </button>
        </div>

        <div class="bg-white dark:bg-slate-900 overflow-hidden rounded-xl border border-slate-200 dark:border-slate-800">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-400">
                        <tr>
                            <th class="px-6 py-3 font-medium" scope="col">
                                <div class="flex items-center gap-1 cursor-pointer">Nom du Fournisseur <span class="material-symbols-outlined text-base">unfold_more</span></div>
                            </th>
                            <th class="px-6 py-3 font-medium" scope="col">
                                <div class="flex items-center gap-1 cursor-pointer">Téléphone <span class="material-symbols-outlined text-base">unfold_more</span></div>
                            </th>
                            <th class="px-6 py-3 font-medium" scope="col">
                                <div class="flex items-center gap-1 cursor-pointer">Adresse <span class="material-symbols-outlined text-base">unfold_more</span></div>
                            </th>
                            <th class="px-6 py-3 font-medium text-right" scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-t border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/50">
                            <td class="px-6 py-4 font-medium text-slate-900 dark:text-white">BatiPlus Sénégal</td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-400">+221 77 123 45 67</td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-400">Dakar, Sacré-Cœur</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <button class="p-2 text-slate-500 hover:text-primary dark:hover:text-primary" title="Modifier"><span class="material-symbols-outlined text-lg">edit</span></button>
                                    <button class="p-2 text-slate-500 hover:text-red-600 dark:hover:text-red-500" title="Supprimer"><span class="material-symbols-outlined text-lg">delete</span></button>
                                </div>
                            </td>
                        </tr>
                        <tr class="border-t border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/50">
                            <td class="px-6 py-4 font-medium text-slate-900 dark:text-white">Matériaux du Sahel</td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-400">+221 76 345 67 89</td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-400">Saint-Louis, Sor</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <button class="p-2 text-slate-500 hover:text-primary dark:hover:text-primary" title="Modifier"><span class="material-symbols-outlined text-lg">edit</span></button>
                                    <button class="p-2 text-slate-500 hover:text-red-600 dark:hover:text-red-500" title="Supprimer"><span class="material-symbols-outlined text-lg">delete</span></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <nav aria-label="Table navigation" class="flex items-center justify-between p-4 border-t border-slate-200 dark:border-slate-800">
                <span class="text-sm font-normal text-slate-500 dark:text-slate-400">Affichage de <span class="font-semibold text-slate-900 dark:text-white">1-5</span> sur <span class="font-semibold text-slate-900 dark:text-white">100</span></span>
                <ul class="inline-flex items-center -space-x-px">
                    <li><a class="px-3 h-8 ml-0 leading-tight text-slate-500 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-l-lg hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800 dark:hover:text-white flex items-center" href="#">Précédent</a></li>
                    <li><a class="px-3 h-8 leading-tight text-slate-500 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-r-lg hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800 dark:hover:text-white flex items-center" href="#">Suivant</a></li>
                </ul>
            </nav>
        </div>
    </div>
</x-fournisseurs-layout>
