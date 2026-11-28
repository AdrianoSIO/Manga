```blade
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-red-600">
                    準備 • Preparation
                </p>
                <h2 class="mt-1 text-2xl font-black uppercase text-zinc-950 dark:text-zinc-100">
                    {{ $possibilite->nom }}
                </h2>
            </div>

            <a href="{{ route('projets.show', $projet) }}"
               class="border-2 border-zinc-950 bg-red-600 px-4 py-2
                      text-center text-xs font-black uppercase tracking-wider text-white
                      shadow-[4px_4px_0_#18181b]
                      transition hover:translate-x-1 hover:translate-y-1 hover:shadow-none
                      dark:border-zinc-100 dark:shadow-[4px_4px_0_#f4f4f5]">
                ← Retour au projet
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#f4f1e9] py-8 dark:bg-zinc-950">
        <div class="mx-auto max-w-7xl space-y-7 px-4 sm:px-6 lg:px-8">

            {{-- Messages --}}
            @if (session('success'))
                <div class="border-l-4 border-red-600 bg-white px-4 py-3
                            text-sm font-bold text-zinc-800 shadow-[3px_3px_0_#18181b]
                            dark:bg-zinc-900 dark:text-zinc-100 dark:shadow-[3px_3px_0_#3f3f46]">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="border-l-4 border-red-600 bg-white p-4
                            text-sm text-zinc-800 shadow-[3px_3px_0_#18181b]
                            dark:bg-zinc-900 dark:text-zinc-100 dark:shadow-[3px_3px_0_#3f3f46]">
                    <p class="font-black uppercase">Une erreur est survenue</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Présentation --}}
            <section class="relative overflow-hidden border-2 border-zinc-950 bg-[#fffdf8] p-6
                            shadow-[6px_6px_0_#18181b]
                            dark:border-zinc-700 dark:bg-zinc-900 dark:shadow-[6px_6px_0_#3f3f46]">
                <div class="absolute -right-5 -top-10 select-none text-9xl font-black text-red-600/5">
                    準
                </div>

                <div class="relative">
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-red-600">
                        PROJECT • {{ str_pad($projet->id, 3, '0', STR_PAD_LEFT) }}
                    </p>

                    <h1 class="mt-2 text-3xl font-black uppercase text-zinc-950 dark:text-white">
                        Préparer cette possibilité
                    </h1>

                    <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">
                        {{ $projet->nom }} <span class="mx-1 text-red-600">/</span>
                        {{ $possibilite->nom }}
                    </p>

                    <div class="mt-6 grid gap-4 sm:grid-cols-3">
                        <div class="border-2 border-zinc-950 bg-zinc-950 p-4 text-white dark:border-zinc-100 dark:bg-zinc-100 dark:text-zinc-950">
                            <p class="text-[9px] font-black uppercase tracking-widest opacity-60">
                                Progression
                            </p>
                            <p class="mt-1 text-3xl font-black">{{ $progression }}%</p>
                        </div>

                        <div class="border-2 border-zinc-950 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800">
                            <p class="text-[9px] font-black uppercase tracking-widest text-zinc-500">
                                Terminés
                            </p>
                            <p class="mt-1 text-3xl font-black text-red-600">
                                {{ $elementsTermines }}
                            </p>
                        </div>

                        <div class="border-2 border-zinc-950 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800">
                            <p class="text-[9px] font-black uppercase tracking-widest text-zinc-500">
                                Total éléments
                            </p>
                            <p class="mt-1 text-3xl font-black text-zinc-950 dark:text-white">
                                {{ $totalElements }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 h-4 border-2 border-zinc-950 bg-white p-[2px] dark:border-zinc-600 dark:bg-zinc-800">
                        <div class="h-full bg-red-600 transition-all"
                             style="width: {{ $progression }}%">
                        </div>
                    </div>
                </div>
            </section>

            {{-- Ajouter une catégorie --}}
            <section class="border-2 border-zinc-950 bg-[#fffdf8] p-5
                            shadow-[5px_5px_0_#18181b]
                            dark:border-zinc-700 dark:bg-zinc-900 dark:shadow-[5px_5px_0_#3f3f46]">
                <div class="mb-4">
                    <p class="text-[9px] font-black uppercase tracking-[0.25em] text-red-600">
                        01 • Organisation
                    </p>
                    <h3 class="mt-1 text-lg font-black uppercase text-zinc-950 dark:text-white">
                        Nouvelle catégorie
                    </h3>
                </div>

                <form method="POST"
                      action="{{ route('projets.checklist.categories.store', [
                          'projet' => $projet->id,
                          'possibilite' => $possibilite->id,
                      ]) }}"
                      class="flex flex-col gap-3 sm:flex-row">
                    @csrf

                    <input type="text" name="nom" maxlength="255"
                           value="{{ old('nom') }}"
                           placeholder="Ex : Valise, Documents, Réservations..."
                           required
                           class="min-w-0 flex-1 border-2 border-zinc-950 bg-white px-4 py-3
                                  text-sm font-bold text-zinc-950 placeholder:text-zinc-400
                                  focus:border-red-600 focus:ring-0
                                  dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">

                    <button type="submit"
                            class="border-2 border-zinc-950 bg-red-600 px-6 py-3
                                   text-xs font-black uppercase tracking-wider text-white
                                   shadow-[4px_4px_0_#18181b]
                                   transition hover:translate-x-1 hover:translate-y-1 hover:shadow-none
                                   dark:border-zinc-100 dark:shadow-[4px_4px_0_#f4f4f5]">
                        ＋ Ajouter
                    </button>
                </form>
            </section>

            {{-- Catégories --}}
            <section>
                <div class="mb-5 flex items-end justify-between gap-3">
                    <div>
                        <p class="text-[9px] font-black uppercase tracking-[0.25em] text-red-600">
                            02 • Checklist
                        </p>
                        <h3 class="mt-1 text-2xl font-black uppercase text-zinc-950 dark:text-white">
                            Mes catégories
                        </h3>
                    </div>
                    <span class="text-xs font-black text-zinc-400">
                        {{ $possibilite->categoriesPreparation->count() }} CAT.
                    </span>
                </div>

                @forelse ($possibilite->categoriesPreparation as $categorie)
                    <article class="mb-6 border-2 border-zinc-950 bg-[#fffdf8]
                                    shadow-[5px_5px_0_#18181b]
                                    dark:border-zinc-700 dark:bg-zinc-900 dark:shadow-[5px_5px_0_#3f3f46]">

                        {{-- En-tête catégorie --}}
                        <div class="flex flex-col gap-3 border-b-2 border-zinc-950 bg-zinc-950 p-4
                                    sm:flex-row sm:items-center sm:justify-between
                                    dark:border-zinc-700 dark:bg-zinc-800">
                            <div>
                                <p class="text-[9px] font-black uppercase tracking-widest text-red-500">
                                    CATEGORY
                                </p>
                                <h4 class="mt-1 text-lg font-black uppercase text-white">
                                    {{ $categorie->nom }}
                                </h4>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                <button type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#edit-category-{{ $categorie->id }}"
                                        class="border border-white/40 px-3 py-2 text-[10px]
                                               font-black uppercase tracking-wider text-white
                                               transition hover:bg-white hover:text-zinc-950">
                                    Modifier
                                </button>

                                <form method="POST"
                                      action="{{ route('projets.checklist.categories.destroy', [
                                          'projet' => $projet->id,
                                          'possibilite' => $possibilite->id,
                                          'categorie' => $categorie->id,
                                      ]) }}"
                                      onsubmit="return confirm('Supprimer cette catégorie et ses éléments ?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="border border-red-500 px-3 py-2 text-[10px]
                                                   font-black uppercase tracking-wider text-red-400
                                                   transition hover:bg-red-600 hover:text-white">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="space-y-5 p-4 sm:p-5">

                            {{-- Modifier catégorie --}}
                            <div id="edit-category-{{ $categorie->id }}" class="collapse">
                                <form method="POST"
                                      action="{{ route('projets.checklist.categories.update', [
                                          'projet' => $projet->id,
                                          'possibilite' => $possibilite->id,
                                          'categorie' => $categorie->id,
                                      ]) }}"
                                      class="flex flex-col gap-2 sm:flex-row">
                                    @csrf
                                    @method('PATCH')

                                    <input type="text" name="nom"
                                           value="{{ $categorie->nom }}"
                                           maxlength="255" required
                                           class="min-w-0 flex-1 border-2 border-zinc-950 bg-white px-3 py-2
                                                  text-sm font-bold focus:border-red-600 focus:ring-0
                                                  dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">

                                    <button type="submit"
                                            class="bg-zinc-950 px-4 py-2 text-xs font-black uppercase text-white
                                                   hover:bg-red-600 dark:bg-zinc-700">
                                        Enregistrer
                                    </button>
                                </form>
                            </div>

                            {{-- Ajouter élément --}}
                            <div class="border-2 border-dashed border-zinc-300 p-4 dark:border-zinc-700">
                                <p class="mb-3 text-[10px] font-black uppercase tracking-widest text-red-600">
                                    ＋ Ajouter un élément
                                </p>

                                <form method="POST"
                                      action="{{ route('projets.checklist.elements.store', [
                                          'projet' => $projet->id,
                                          'possibilite' => $possibilite->id,
                                          'categorie' => $categorie->id,
                                      ]) }}"
                                      class="grid gap-2 md:grid-cols-2">
                                    @csrf

                                    <input type="text" name="nom"
                                           placeholder="Nom de l'élément"
                                           required
                                           class="border-2 border-zinc-950 bg-white px-3 py-2 text-sm
                                                  font-bold focus:border-red-600 focus:ring-0
                                                  dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">

                                    <input type="text" name="description"
                                           placeholder="Description facultative"
                                           class="border-2 border-zinc-950 bg-white px-3 py-2 text-sm
                                                  focus:border-red-600 focus:ring-0
                                                  dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">

                                    <div class="md:col-span-2">
                                        <button type="submit"
                                                class="bg-red-600 px-4 py-2 text-[10px] font-black
                                                       uppercase tracking-wider text-white
                                                       transition hover:bg-zinc-950">
                                            Ajouter à la checklist
                                        </button>
                                    </div>
                                </form>
                            </div>

                            {{-- Liste éléments --}}
                            <div>
                                <div class="mb-3 flex items-center justify-between">
                                    <h5 class="text-xs font-black uppercase tracking-widest text-zinc-500 dark:text-zinc-400">
                                        Éléments à faire
                                    </h5>
                                    <span class="text-[10px] font-black text-zinc-400">
                                        {{ $categorie->elements->where('termine', true)->count() }}
                                        / {{ $categorie->elements->count() }}
                                    </span>
                                </div>

                                @forelse ($categorie->elements as $element)
                                    <div class="mb-2 border border-zinc-200 bg-white p-3
                                                dark:border-zinc-700 dark:bg-zinc-800">
                                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                                            <div class="flex min-w-0 items-start gap-3">
                                                <form method="POST"
                                                      action="{{ route('projets.checklist.elements.toggle', [
                                                          'projet' => $projet->id,
                                                          'possibilite' => $possibilite->id,
                                                          'categorie' => $categorie->id,
                                                          'element' => $element->id,
                                                      ]) }}">
                                                    @csrf
                                                    @method('PATCH')

                                                    <input type="checkbox"
                                                           onchange="this.form.submit()"
                                                           @checked($element->termine)
                                                           aria-label="Marquer {{ $element->nom }} comme terminé"
                                                           class="mt-1 h-5 w-5 cursor-pointer rounded-none
                                                                  border-2 border-zinc-950 text-red-600
                                                                  focus:ring-red-600">
                                                </form>

                                                <div class="min-w-0">
                                                    <p class="break-words text-sm font-black
                                                              {{ $element->termine ? 'text-zinc-400 line-through' : 'text-zinc-950 dark:text-white' }}">
                                                        {{ $element->nom }}
                                                    </p>

                                                    @if ($element->description)
                                                        <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                                                            {{ $element->description }}
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="flex shrink-0 gap-2">
                                                <button type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#edit-element-{{ $element->id }}"
                                                        class="border border-zinc-300 px-3 py-2 text-[10px]
                                                               font-black uppercase text-zinc-700
                                                               hover:border-red-600 hover:text-red-600
                                                               dark:border-zinc-600 dark:text-zinc-300">
                                                    Modifier
                                                </button>

                                                <form method="POST"
                                                      action="{{ route('projets.checklist.elements.destroy', [
                                                          'projet' => $projet->id,
                                                          'possibilite' => $possibilite->id,
                                                          'categorie' => $categorie->id,
                                                          'element' => $element->id,
                                                      ]) }}"
                                                      onsubmit="return confirm('Supprimer cet élément ?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="border border-red-300 px-3 py-2 text-[10px]
                                                                   font-black uppercase text-red-600
                                                                   hover:bg-red-600 hover:text-white">
                                                        Supprimer
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                        {{-- Modifier élément --}}
                                        <div id="edit-element-{{ $element->id }}" class="collapse mt-3">
                                            <form method="POST"
                                                  action="{{ route('projets.checklist.elements.update', [
                                                      'projet' => $projet->id,
                                                      'possibilite' => $possibilite->id,
                                                      'categorie' => $categorie->id,
                                                      'element' => $element->id,
                                                  ]) }}"
                                                  class="grid gap-2 md:grid-cols-2">
                                                @csrf
                                                @method('PATCH')

                                                <input type="text" name="nom"
                                                       value="{{ $element->nom }}" required
                                                       class="border-2 border-zinc-950 bg-white px-3 py-2 text-sm
                                                              focus:border-red-600 focus:ring-0
                                                              dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">

                                                <input type="text" name="description"
                                                       value="{{ $element->description }}"
                                                       placeholder="Description"
                                                       class="border-2 border-zinc-950 bg-white px-3 py-2 text-sm
                                                              focus:border-red-600 focus:ring-0
                                                              dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">

                                                <div class="md:col-span-2">
                                                    <button type="submit"
                                                            class="bg-zinc-950 px-4 py-2 text-[10px]
                                                                   font-black uppercase text-white
                                                                   hover:bg-red-600 dark:bg-zinc-700">
                                                        Enregistrer
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <p class="border border-dashed border-zinc-300 p-4 text-center
                                              text-xs font-bold text-zinc-400 dark:border-zinc-700">
                                        Aucun élément dans cette catégorie.
                                    </p>
                                @endforelse
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="border-2 border-zinc-950 bg-[#fffdf8] p-8 text-center
                                shadow-[5px_5px_0_#18181b]
                                dark:border-zinc-700 dark:bg-zinc-900 dark:shadow-[5px_5px_0_#3f3f46]">
                        <p class="text-4xl font-black text-red-600">準</p>
                        <h4 class="mt-3 text-lg font-black uppercase text-zinc-950 dark:text-white">
                            Aucune catégorie
                        </h4>
                        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                            Commence par créer une catégorie pour organiser ta préparation.
                        </p>
                    </div>
                @endforelse
            </section>

            {{-- Notes --}}
            <section class="border-2 border-zinc-950 bg-[#fffdf8] p-5
                            shadow-[5px_5px_0_#18181b]
                            dark:border-zinc-700 dark:bg-zinc-900 dark:shadow-[5px_5px_0_#3f3f46]">
                <div class="mb-5">
                    <p class="text-[9px] font-black uppercase tracking-[0.25em] text-red-600">
                        03 • Mémo personnel
                    </p>
                    <h3 class="mt-1 text-2xl font-black uppercase text-zinc-950 dark:text-white">
                        Mes notes
                    </h3>
                    <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">
                        Des notes libres, indépendantes des catégories et des éléments.
                    </p>
                </div>

                <form method="POST"
                      action="{{ route('projets.checklist.notes.store', [
                          'projet' => $projet->id,
                          'possibilite' => $possibilite->id,
                      ]) }}">
                    @csrf

                    <textarea name="contenu" rows="4" required
                              placeholder="Écris tes idées, informations ou rappels..."
                              class="w-full border-2 border-zinc-950 bg-white p-4 text-sm
                                     text-zinc-950 placeholder:text-zinc-400
                                     focus:border-red-600 focus:ring-0
                                     dark:border-zinc-600 dark:bg-zinc-800 dark:text-white"></textarea>

                    <button type="submit"
                            class="mt-3 border-2 border-zinc-950 bg-red-600 px-5 py-3
                                   text-[10px] font-black uppercase tracking-wider text-white
                                   shadow-[4px_4px_0_#18181b]
                                   transition hover:translate-x-1 hover:translate-y-1 hover:shadow-none
                                   dark:border-zinc-100 dark:shadow-[4px_4px_0_#f4f4f5]">
                        ＋ Ajouter une note
                    </button>
                </form>

                <div class="mt-6 space-y-3">
                    @forelse ($possibilite->notesPreparation as $note)
                        <article class="border border-zinc-200 bg-white p-4
                                        dark:border-zinc-700 dark:bg-zinc-800">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0">
                                    <p class="whitespace-pre-line break-words text-sm leading-6 text-zinc-800 dark:text-zinc-200">
                                        {{ $note->contenu }}
                                    </p>
                                    <p class="mt-3 text-[9px] font-black uppercase tracking-widest text-zinc-400">
                                        {{ $note->created_at?->format('d/m/Y à H:i') }}
                                    </p>
                                </div>

                                <form method="POST"
                                      action="{{ route('projets.checklist.notes.destroy', [
                                          'projet' => $projet->id,
                                          'possibilite' => $possibilite->id,
                                          'note' => $note->id,
                                      ]) }}"
                                      onsubmit="return confirm('Supprimer cette note ?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="border border-red-300 px-3 py-2 text-[10px]
                                                   font-black uppercase text-red-600
                                                   hover:bg-red-600 hover:text-white">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <p class="border border-dashed border-zinc-300 p-4 text-center
                                  text-xs font-bold text-zinc-400 dark:border-zinc-700">
                            Aucune note pour le moment.
                        </p>
                    @endforelse
                </div>
            </section>

            <p class="pb-4 text-center text-[9px] font-black uppercase tracking-[0.3em] text-zinc-400">
                計画 • Organise tes idées, avance étape par étape
            </p>

        </div>
    </div>

</x-app-layout>
```