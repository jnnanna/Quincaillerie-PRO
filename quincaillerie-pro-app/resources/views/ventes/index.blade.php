<x-ventes-layout>
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
            <div class="flex flex-col">
                <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">Historique des Ventes</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Consultez et gérez toutes les transactions de vente.</p>
            </div>
            <button class="flex items-center justify-center gap-2 h-10 px-4 bg-primary text-white rounded-lg text-sm font-semibold hover:bg-primary/90">
                <span class="material-symbols-outlined">add</span>
                <span class="truncate">Nouvelle Vente</span>
            </button>
        </div>

        <div class="mb-6">
            <label class="flex flex-col">
                <div class="flex w-full flex-1 items-stretch rounded-lg h-12">
                    <div class="text-gray-400 flex bg-white dark:bg-gray-800 items-center justify-center pl-4 rounded-l-lg border border-border-color dark:border-gray-700 border-r-0">
                        <span class="material-symbols-outlined">search</span>
                    </div>
                    <input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-gray-800 dark:text-gray-200 focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-border-color dark:border-gray-700 bg-white dark:bg-gray-800 h-full placeholder:text-gray-400 dark:placeholder-gray-500 px-4 rounded-l-none border-l-0 pl-2 text-base font-normal leading-normal" placeholder="Rechercher par ID de vente ou nom de client..." value="" />
                </div>
            </label>
        </div>

        <div class="bg-white dark:bg-gray-900 border border-border-color dark:border-gray-700 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                        <tr>
                            <th class="px-6 py-3 font-semibold" scope="col">ID Vente</th>
                            <th class="px-6 py-3 font-semibold" scope="col">Date</th>
                            <th class="px-6 py-3 font-semibold" scope="col">Client</th>
                            <th class="px-6 py-3 font-semibold text-right" scope="col">Montant Total</th>
                            <th class="px-6 py-3 font-semibold text-center" scope="col">Statut</th>
                            <th class="px-6 py-3 font-semibold" scope="col"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-color dark:divide-gray-700">
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
                            <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-100 whitespace-nowrap">#00124</td>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400 whitespace-nowrap">15/07/2023</td>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400 whitespace-nowrap">Moussa Diop</td>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400 whitespace-nowrap text-right">150,000 XOF</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-success/10 text-success dark:bg-success/20">Payé</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <a class="font-medium text-primary hover:underline" href="#">Voir Détails</a>
                            </td>
                        </tr>
                        <tr class="bg-primary/5 dark:bg-primary/10">
                            <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-100 whitespace-nowrap">#00123</td>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400 whitespace-nowrap">14/07/2023</td>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400 whitespace-nowrap">Fatima Sarr</td>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400 whitespace-nowrap text-right">75,500 XOF</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-accent/10 text-accent dark:bg-accent/20">Partiel</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <a class="font-medium text-primary hover:underline" href="#">Voir Détails</a>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
                            <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-100 whitespace-nowrap">#00122</td>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400 whitespace-nowrap">12/07/2023</td>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400 whitespace-nowrap">Cheikh Fall</td>
                            <td class="px-6 py-4 text-gray-500 dark:text-gray-400 whitespace-nowrap text-right">210,000 XOF</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-danger/10 text-danger dark:bg-danger/20">Impayé</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <a class="font-medium text-primary hover:underline" href="#">Voir Détails</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <nav aria-label="Table navigation" class="flex items-center justify-between p-4 border-t border-border-color dark:border-gray-700">
                <span class="text-sm font-normal text-gray-500 dark:text-gray-400">Affichage de <span class="font-semibold text-gray-900 dark:text-white">1-4</span> sur <span class="font-semibold text-gray-900 dark:text-white">100</span></span>
                <div class="inline-flex items-center -space-x-px">
                    <a class="px-3 h-8 ml-0 leading-tight text-gray-500 bg-white dark:bg-gray-800 border border-border-color dark:border-gray-700 rounded-l-lg hover:bg-gray-100 dark:hover:bg-gray-700 dark:hover:text-white" href="#">Précédent</a>
                    <a class="px-3 h-8 leading-tight text-gray-500 bg-white dark:bg-gray-800 border border-border-color dark:border-gray-700 rounded-r-lg hover:bg-gray-100 dark:hover:bg-gray-700 dark:hover:text-white" href="#">Suivant</a>
                </div>
            </nav>
        </div>
    </div>
</x-ventes-layout>
