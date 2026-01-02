<x-dashboard-layout>
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
            <p class="text-neutral-text dark:text-neutral-text-dark text-4xl font-black leading-tight tracking-[-0.033em]">Tableau de Bord</p>
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-gray-500 dark:text-gray-400">notifications</span>
                <div class="rounded-full size-10 bg-primary/10 text-primary flex items-center justify-center font-bold">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
            </div>
        </div>

        <div class="flex gap-2 mb-6 overflow-x-auto pb-2">
            <button class="flex h-9 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-primary text-white px-4">
                <p class="text-sm font-medium leading-normal">Aujourd'hui</p>
            </button>
            <button class="flex h-9 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-white dark:bg-gray-700 border border-neutral-border dark:border-neutral-border-dark px-4 hover:bg-gray-50 dark:hover:bg-gray-600">
                <p class="text-sm font-medium leading-normal">7 derniers jours</p>
            </button>
            <button class="flex h-9 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-white dark:bg-gray-700 border border-neutral-border dark:border-neutral-border-dark px-4 hover:bg-gray-50 dark:hover:bg-gray-600">
                <p class="text-sm font-medium leading-normal">Mois en cours</p>
            </button>
            <button class="flex h-9 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-white dark:bg-gray-700 border border-neutral-border dark:border-neutral-border-dark pl-4 pr-2 hover:bg-gray-50 dark:hover:bg-gray-600">
                <p class="text-sm font-medium leading-normal">Année en cours</p>
                <span class="material-symbols-outlined text-base">expand_more</span>
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-gray-800 border border-neutral-border dark:border-neutral-border-dark">
                <p class="text-neutral-text dark:text-neutral-text-dark text-base font-medium leading-normal">Ventes du Jour</p>
                <p class="text-neutral-text dark:text-neutral-text-dark tracking-light text-3xl font-bold leading-tight">1,250,000 CFA</p>
                <p class="text-success text-sm font-medium leading-normal flex items-center gap-1"><span class="material-symbols-outlined text-base">arrow_upward</span>+5.2%</p>
            </div>
            <div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-gray-800 border border-neutral-border dark:border-neutral-border-dark">
                <p class="text-neutral-text dark:text-neutral-text-dark text-base font-medium leading-normal">Achats du Mois</p>
                <p class="text-neutral-text dark:text-neutral-text-dark tracking-light text-3xl font-bold leading-tight">5,400,000 CFA</p>
                <p class="text-danger text-sm font-medium leading-normal flex items-center gap-1"><span class="material-symbols-outlined text-base">arrow_downward</span>-1.8%</p>
            </div>
            <div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-gray-800 border border-neutral-border dark:border-neutral-border-dark">
                <p class="text-neutral-text dark:text-neutral-text-dark text-base font-medium leading-normal">Valeur du Stock</p>
                <p class="text-neutral-text dark:text-neutral-text-dark tracking-light text-3xl font-bold leading-tight">15,8M CFA</p>
                <p class="text-success text-sm font-medium leading-normal flex items-center gap-1"><span class="material-symbols-outlined text-base">arrow_upward</span>+0.5%</p>
            </div>
            <div class="flex flex-col gap-2 rounded-xl p-6 bg-white dark:bg-gray-800 border border-neutral-border dark:border-neutral-border-dark">
                <p class="text-neutral-text dark:text-neutral-text-dark text-base font-medium leading-normal">Articles en Stock Faible</p>
                <p class="text-neutral-text dark:text-neutral-text-dark tracking-light text-3xl font-bold leading-tight">12</p>
                <p class="text-warning text-sm font-medium leading-normal flex items-center gap-1"><span class="material-symbols-outlined text-base">warning</span>+2 depuis hier</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <div class="lg:col-span-2 flex flex-col gap-4 rounded-xl border border-neutral-border dark:border-neutral-border-dark p-6 bg-white dark:bg-gray-800">
                <p class="text-neutral-text dark:text-neutral-text-dark text-lg font-semibold leading-normal">Ventes par Catégorie</p>
                <div class="grid min-h-[240px] grid-flow-col gap-6 grid-rows-[1fr_auto] items-end justify-items-center px-3">
                    <div class="bg-primary/20 dark:bg-primary/30 w-full rounded-t" style="height: 60%;"><div class="sr-only">60%</div></div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Ciment</p>
                    <div class="bg-primary/20 dark:bg-primary/30 w-full rounded-t" style="height: 85%;"><div class="sr-only">85%</div></div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Peinture</p>
                    <div class="bg-primary/20 dark:bg-primary/30 w-full rounded-t" style="height: 40%;"><div class="sr-only">40%</div></div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Outils</p>
                    <div class="bg-primary w-full rounded-t" style="height: 95%;"><div class="sr-only">95%</div></div>
                    <p class="text-primary font-bold text-sm">Plomberie</p>
                    <div class="bg-primary/20 dark:bg-primary/30 w-full rounded-t" style="height: 30%;"><div class="sr-only">30%</div></div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">Électricité</p>
                </div>
            </div>

            <div class="flex flex-col gap-4 rounded-xl border border-neutral-border dark:border-neutral-border-dark p-6 bg-white dark:bg-gray-800">
                <p class="text-neutral-text dark:text-neutral-text-dark text-lg font-semibold leading-normal">Alertes de Stock Faible</p>
                <ul class="space-y-3">
                    <li class="flex items-center justify-between">
                        <span class="font-medium text-sm">Ciment BTL 50kg</span>
                        <span class="text-sm text-warning font-bold bg-warning/10 px-2 py-0.5 rounded">5 restants</span>
                    </li>
                    <li class="flex items-center justify-between">
                        <span class="font-medium text-sm">Peinture Dulux Blanc 20L</span>
                        <span class="text-sm text-warning font-bold bg-warning/10 px-2 py-0.5 rounded">8 restants</span>
                    </li>
                    <li class="flex items-center justify-between">
                        <span class="font-medium text-sm">Marteau en acier</span>
                        <span class="text-sm text-danger font-bold bg-danger/10 px-2 py-0.5 rounded">En rupture</span>
                    </li>
                    <li class="flex items-center justify-between">
                        <span class="font-medium text-sm">Robinet Mitigeur</span>
                        <span class="text-sm text-warning font-bold bg-warning/10 px-2 py-0.5 rounded">3 restants</span>
                    </li>
                </ul>
                <button class="w-full mt-auto text-sm font-semibold text-primary hover:underline">Voir tout</button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-neutral-border dark:border-neutral-border-dark overflow-hidden">
                <h3 class="text-lg font-semibold p-4 border-b border-neutral-border dark:border-neutral-border-dark">Ventes Récentes</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 dark:bg-gray-700 text-xs uppercase text-gray-700 dark:text-gray-400">
                            <tr>
                                <th class="px-4 py-3" scope="col">ID Commande</th>
                                <th class="px-4 py-3" scope="col">Client</th>
                                <th class="px-4 py-3" scope="col">Total</th>
                                <th class="px-4 py-3" scope="col">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                <td class="px-4 py-3 font-medium">#CMD-0123</td>
                                <td class="px-4 py-3">Moussa Diop</td>
                                <td class="px-4 py-3">75,000 CFA</td>
                                <td class="px-4 py-3"><span class="bg-success/10 text-success text-xs font-medium me-2 px-2.5 py-0.5 rounded-full">Payé</span></td>
                            </tr>
                            <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                <td class="px-4 py-3 font-medium">#CMD-0122</td>
                                <td class="px-4 py-3">Fatou Sarr</td>
                                <td class="px-4 py-3">150,500 CFA</td>
                                <td class="px-4 py-3"><span class="bg-success/10 text-success text-xs font-medium me-2 px-2.5 py-0.5 rounded-full">Payé</span></td>
                            </tr>
                            <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                <td class="px-4 py-3 font-medium">#CMD-0121</td>
                                <td class="px-4 py-3">Entreprise BTP</td>
                                <td class="px-4 py-3">820,000 CFA</td>
                                <td class="px-4 py-3"><span class="bg-warning/10 text-warning text-xs font-medium me-2 px-2.5 py-0.5 rounded-full">En attente</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-600">
                                <td class="px-4 py-3 font-medium">#CMD-0120</td>
                                <td class="px-4 py-3">Ibrahima Fall</td>
                                <td class="px-4 py-3">35,200 CFA</td>
                                <td class="px-4 py-3"><span class="bg-success/10 text-success text-xs font-medium me-2 px-2.5 py-0.5 rounded-full">Payé</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl border border-neutral-border dark:border-neutral-border-dark overflow-hidden">
                <h3 class="text-lg font-semibold p-4 border-b border-neutral-border dark:border-neutral-border-dark">Achats Récents</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 dark:bg-gray-700 text-xs uppercase text-gray-700 dark:text-gray-400">
                            <tr>
                                <th class="px-4 py-3" scope="col">ID Achat</th>
                                <th class="px-4 py-3" scope="col">Fournisseur</th>
                                <th class="px-4 py-3" scope="col">Total</th>
                                <th class="px-4 py-3" scope="col">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                <td class="px-4 py-3 font-medium">#ACH-554</td>
                                <td class="px-4 py-3">SOCOCIM</td>
                                <td class="px-4 py-3">2,500,000 CFA</td>
                                <td class="px-4 py-3"><span class="bg-success/10 text-success text-xs font-medium me-2 px-2.5 py-0.5 rounded-full">Reçu</span></td>
                            </tr>
                            <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                <td class="px-4 py-3 font-medium">#ACH-553</td>
                                <td class="px-4 py-3">SEN PEINTURE</td>
                                <td class="px-4 py-3">850,000 CFA</td>
                                <td class="px-4 py-3"><span class="bg-primary/10 text-primary text-xs font-medium me-2 px-2.5 py-0.5 rounded-full">Commandé</span></td>
                            </tr>
                            <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                <td class="px-4 py-3 font-medium">#ACH-552</td>
                                <td class="px-4 py-3">QUIFEK</td>
                                <td class="px-4 py-3">1,200,000 CFA</td>
                                <td class="px-4 py-3"><span class="bg-success/10 text-success text-xs font-medium me-2 px-2.5 py-0.5 rounded-full">Reçu</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-600">
                                <td class="px-4 py-3 font-medium">#ACH-551</td>
                                <td class="px-4 py-3">SOCOCIM</td>
                                <td class="px-4 py-3">1,800,000 CFA</td>
                                <td class="px-4 py-3"><span class="bg-success/10 text-success text-xs font-medium me-2 px-2.5 py-0.5 rounded-full">Reçu</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
