<x-clients-layout>
    <div class="max-w-7xl mx-auto" x-data="{ open: false }">
        <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
            <h1 class="text-text-light dark:text-text-dark text-3xl font-bold leading-tight tracking-tight">Gestion des Clients</h1>
            <button @click="open = true" class="flex items-center justify-center rounded-lg h-10 bg-primary text-white gap-2 text-sm font-bold leading-normal tracking-wide min-w-0 px-4 hover:bg-primary/90 transition-colors">
                <span class="material-symbols-outlined !text-xl">add</span>
                <span class="truncate">Ajouter un Client</span>
            </button>
        </div>

        <div class="space-y-4 mb-6">
            <div>
                <div class="relative">
                    <div class="text-text-muted-light dark:text-text-muted-dark absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <span class="material-symbols-outlined">search</span>
                    </div>
                    <input class="form-input w-full min-w-0 rounded-lg text-text-light dark:text-text-dark bg-neutral-light dark:bg-neutral-dark border-border-light dark:border-border-dark focus:border-primary focus:ring-primary h-12 placeholder:text-text-muted-light dark:placeholder:text-text-muted-dark pl-10 pr-4 text-base font-normal leading-normal" placeholder="Rechercher par nom, téléphone..." value="" />
                </div>
            </div>

            <div class="flex gap-3">
                <button class="flex h-9 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-neutral-light dark:bg-neutral-dark border border-border-light dark:border-border-dark pl-4 pr-3 hover:bg-primary/10 transition-colors">
                    <p class="text-text-light dark:text-text-dark text-sm font-medium leading-normal">Filtrer par statut</p>
                    <span class="material-symbols-outlined !text-xl text-text-muted-light dark:text-text-muted-dark">expand_more</span>
                </button>
                <button class="flex h-9 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-neutral-light dark:bg-neutral-dark border border-border-light dark:border-border-dark pl-4 pr-3 hover:bg-primary/10 transition-colors">
                    <p class="text-text-light dark:text-text-dark text-sm font-medium leading-normal">Filtrer par ville</p>
                    <span class="material-symbols-outlined !text-xl text-text-muted-light dark:text-text-muted-dark">expand_more</span>
                </button>
                <button class="flex h-9 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-neutral-light dark:bg-neutral-dark border border-border-light dark:border-border-dark pl-4 pr-3 hover:bg-primary/10 transition-colors">
                    <p class="text-text-light dark:text-text-dark text-sm font-medium leading-normal">Trier par</p>
                    <span class="material-symbols-outlined !text-xl text-text-muted-light dark:text-text-muted-dark">expand_more</span>
                </button>
            </div>
        </div>

        <div class="bg-neutral-light dark:bg-neutral-dark rounded-xl border border-border-light dark:border-border-dark overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-background-light dark:bg-background-dark text-xs text-text-muted-light dark:text-text-muted-dark uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4 font-semibold" scope="col">Nom</th>
                            <th class="px-6 py-4 font-semibold" scope="col">Téléphone</th>
                            <th class="px-6 py-4 font-semibold" scope="col">Adresse</th>
                            <th class="px-6 py-4 font-semibold text-right" scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-border-light dark:border-border-dark hover:bg-primary/5">
                            <td class="px-6 py-4 font-medium text-text-light dark:text-text-dark whitespace-nowrap">Amina Diallo</td>
                            <td class="px-6 py-4 text-text-muted-light dark:text-text-muted-dark">77 123 45 67</td>
                            <td class="px-6 py-4 text-text-muted-light dark:text-text-muted-dark">Sicap Mbao, Dakar</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button class="p-2 rounded-full hover:bg-accent-blue/10 text-accent-blue transition-colors"><span class="material-symbols-outlined !text-xl">edit</span></button>
                                <button class="p-2 rounded-full hover:bg-danger/10 text-danger transition-colors"><span class="material-symbols-outlined !text-xl">delete</span></button>
                            </td>
                        </tr>
                        <tr class="border-b border-border-light dark:border-border-dark hover:bg-primary/5">
                            <td class="px-6 py-4 font-medium text-text-light dark:text-text-dark whitespace-nowrap">Moussa Faye</td>
                            <td class="px-6 py-4 text-text-muted-light dark:text-text-muted-dark">78 987 65 43</td>
                            <td class="px-6 py-4 text-text-muted-light dark:text-text-muted-dark">Fass Paillote, Dakar</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button class="p-2 rounded-full hover:bg-accent-blue/10 text-accent-blue transition-colors"><span class="material-symbols-outlined !text-xl">edit</span></button>
                                <button class="p-2 rounded-full hover:bg-danger/10 text-danger transition-colors"><span class="material-symbols-outlined !text-xl">delete</span></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <nav aria-label="Table navigation" class="flex items-center justify-between p-4">
                <span class="text-sm font-normal text-text-muted-light dark:text-text-muted-dark">Montrant <span class="font-semibold text-text-light dark:text-text-dark">1-5</span> sur <span class="font-semibold text-text-light dark:text-text-dark">100</span></span>
                <ul class="inline-flex -space-x-px text-sm h-8">
                    <li>
                        <a class="flex items-center justify-center px-3 h-8 ml-0 leading-tight text-text-muted-light dark:text-text-muted-dark bg-neutral-light dark:bg-neutral-dark border border-border-light dark:border-border-dark rounded-l-lg hover:bg-primary/10 hover:text-primary" href="#">Précédent</a>
                    </li>
                    <li>
                        <a class="flex items-center justify-center px-3 h-8 leading-tight text-text-muted-light dark:text-text-muted-dark bg-neutral-light dark:bg-neutral-dark border border-border-light dark:border-border-dark hover:bg-primary/10 hover:text-primary" href="#">1</a>
                    </li>
                    <li>
                        <a class="flex items-center justify-center px-3 h-8 leading-tight text-primary bg-primary/20 border border-primary dark:border-primary" href="#">2</a>
                    </li>
                    <li>
                        <a class="flex items-center justify-center px-3 h-8 leading-tight text-text-muted-light dark:text-text-muted-dark bg-neutral-light dark:bg-neutral-dark border border-border-light dark:border-border-dark rounded-r-lg hover:bg-primary/10 hover:text-primary" href="#">Suivant</a>
                    </li>
                </ul>
            </nav>
        </div>

        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center" x-show="open" x-cloak>
            <div class="bg-neutral-light dark:bg-neutral-dark rounded-xl shadow-2xl w-full max-w-lg m-4" @click.away="open = false">
                <div class="flex items-center justify-between p-6 border-b border-border-light dark:border-border-dark">
                    <h3 class="text-xl font-semibold text-text-light dark:text-text-dark">Ajouter un Nouveau Client</h3>
                    <button class="text-text-muted-light dark:text-text-muted-dark bg-transparent hover:bg-accent/10 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center" type="button" @click="open = false">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                <form class="p-6">
                    <div class="space-y-6">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-text-light dark:text-text-dark" for="fullName">Nom complet</label>
                            <input class="form-input w-full rounded-lg bg-background-light dark:bg-background-dark border-border-light dark:border-border-dark focus:ring-primary focus:border-primary" id="fullName" name="fullName" placeholder="ex: Ousmane Cisse" required type="text" />
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-text-light dark:text-text-dark" for="phone">Numéro de téléphone</label>
                            <input class="form-input w-full rounded-lg bg-background-light dark:bg-background-dark border-border-light dark:border-border-dark focus:ring-primary focus:border-primary" id="phone" name="phone" placeholder="ex: 77 123 45 67" required type="tel" />
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-text-light dark:text-text-dark" for="address">Adresse</label>
                            <input class="form-input w-full rounded-lg bg-background-light dark:bg-background-dark border-border-light dark:border-border-dark focus:ring-primary focus:border-primary" id="address" name="address" placeholder="ex: Liberté 6, Dakar" required type="text" />
                        </div>
                    </div>
                    <div class="flex items-center justify-end p-6 pt-8 space-x-2 border-t border-border-light dark:border-border-dark rounded-b mt-6 -mx-6 -mb-6">
                        <button class="h-10 px-4 text-sm font-medium text-text-muted-light dark:text-text-muted-dark bg-neutral-light dark:bg-neutral-dark border border-border-light dark:border-border-dark rounded-lg hover:bg-primary/10 focus:ring-4 focus:outline-none focus:ring-primary/30" type="button" @click="open = false">Annuler</button>
                        <button class="h-10 px-4 text-sm font-bold text-white bg-primary rounded-lg hover:bg-primary/90 focus:ring-4 focus:outline-none focus:ring-primary/30" type="submit">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-clients-layout>
