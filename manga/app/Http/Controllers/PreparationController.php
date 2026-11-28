<?php

namespace App\Http\Controllers;

use App\Models\CategoriePreparation;
use App\Models\ElementPreparation;
use App\Models\NotePreparation;
use App\Models\PossibiliteProjet;
use App\Models\Projet;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PreparationController extends Controller
{
    /**
     * Afficher la préparation d'une possibilité.
     */
    public function index(
        Projet $projet,
        string $possibilite
    ): View {
        $possibilite = $this->trouverPossibilite(
            $projet->id,
            $possibilite
        );

        $possibilite->load([
            'projet',
            'categoriesPreparation.elements',
            'notesPreparation',
        ]);

        $totalElements = $possibilite
            ->elementsPreparation()
            ->count();

        $elementsTermines = $possibilite
            ->elementsPreparation()
            ->where('termine', true)
            ->count();

        $progression = $totalElements > 0
            ? (int) round(($elementsTermines / $totalElements) * 100)
            : 0;

        return view('preparations.index', compact(
            'projet',
            'possibilite',
            'totalElements',
            'elementsTermines',
            'progression'
        ));
    }

    /**
     * Ajouter une catégorie.
     */
    public function storeCategorie(
        Request $request,
        string $projet,
        string $possibilite
    ): RedirectResponse {
        $possibiliteModel = $this->trouverPossibilite(
            $projet,
            $possibilite
        );

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
        ]);

        $ordre = $possibiliteModel
            ->categoriesPreparation()
            ->max('ordre') ?? 0;

        $possibiliteModel->categoriesPreparation()->create([
            'nom' => $validated['nom'],
            'ordre' => $ordre + 1,
        ]);

        return back()->with('success', 'Catégorie ajoutée.');
    }

    /**
     * Modifier une catégorie.
     */
    public function updateCategorie(
        Request $request,
        string $projet,
        string $possibilite,
        string $categorie
    ): RedirectResponse {
        $possibiliteModel = $this->trouverPossibilite(
            $projet,
            $possibilite
        );

        $categorieModel = $this->trouverCategorie(
            $possibiliteModel,
            $categorie
        );

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
        ]);

        $categorieModel->update($validated);

        return back()->with('success', 'Catégorie modifiée.');
    }

    /**
     * Supprimer une catégorie.
     */
    public function destroyCategorie(
        string $projet,
        string $possibilite,
        string $categorie
    ): RedirectResponse {
        $possibiliteModel = $this->trouverPossibilite(
            $projet,
            $possibilite
        );

        $categorieModel = $this->trouverCategorie(
            $possibiliteModel,
            $categorie
        );

        $categorieModel->delete();

        return back()->with('success', 'Catégorie supprimée.');
    }

    /**
     * Ajouter un élément à une catégorie.
     */
    public function storeElement(
        Request $request,
        string $projet,
        string $possibilite,
        string $categorie
    ): RedirectResponse {
        $possibiliteModel = $this->trouverPossibilite(
            $projet,
            $possibilite
        );

        $categorieModel = $this->trouverCategorie(
            $possibiliteModel,
            $categorie
        );

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $ordre = $categorieModel->elements()->max('ordre') ?? 0;

        $categorieModel->elements()->create([
            'nom' => $validated['nom'],
            'description' => $validated['description'] ?? null,
            'ordre' => $ordre + 1,
        ]);

        return back()->with('success', 'Élément ajouté.');
    }

    /**
     * Modifier un élément.
     */
    public function updateElement(
        Request $request,
        string $projet,
        string $possibilite,
        string $categorie,
        string $element
    ): RedirectResponse {
        $possibiliteModel = $this->trouverPossibilite(
            $projet,
            $possibilite
        );

        $categorieModel = $this->trouverCategorie(
            $possibiliteModel,
            $categorie
        );

        $elementModel = $this->trouverElement(
            $categorieModel,
            $element
        );

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $elementModel->update($validated);

        return back()->with('success', 'Élément modifié.');
    }

    /**
     * Cocher ou décocher un élément.
     */
    public function toggleElement(
        string $projet,
        string $possibilite,
        string $categorie,
        string $element
    ): RedirectResponse {
        $possibiliteModel = $this->trouverPossibilite(
            $projet,
            $possibilite
        );

        $categorieModel = $this->trouverCategorie(
            $possibiliteModel,
            $categorie
        );

        $elementModel = $this->trouverElement(
            $categorieModel,
            $element
        );

        $elementModel->update([
            'termine' => ! $elementModel->termine,
        ]);

        return back();
    }

    /**
     * Supprimer un élément.
     */
    public function destroyElement(
        string $projet,
        string $possibilite,
        string $categorie,
        string $element
    ): RedirectResponse {
        $possibiliteModel = $this->trouverPossibilite(
            $projet,
            $possibilite
        );

        $categorieModel = $this->trouverCategorie(
            $possibiliteModel,
            $categorie
        );

        $elementModel = $this->trouverElement(
            $categorieModel,
            $element
        );

        $elementModel->delete();

        return back()->with('success', 'Élément supprimé.');
    }

    /**
     * Ajouter une note libre.
     */
    public function storeNote(
        Request $request,
        string $projet,
        string $possibilite
    ): RedirectResponse {
        $possibiliteModel = $this->trouverPossibilite(
            $projet,
            $possibilite
        );

        $validated = $request->validate([
            'contenu' => ['required', 'string'],
        ]);

        $possibiliteModel->notesPreparation()->create($validated);

        return back()->with('success', 'Note ajoutée.');
    }

    /**
     * Modifier une note.
     */
    public function updateNote(
        Request $request,
        string $projet,
        string $possibilite,
        string $note
    ): RedirectResponse {
        $possibiliteModel = $this->trouverPossibilite(
            $projet,
            $possibilite
        );

        $noteModel = NotePreparation::where(
            'possibilite_projet_id',
            $possibiliteModel->id
        )->findOrFail($note);

        $validated = $request->validate([
            'contenu' => ['required', 'string'],
        ]);

        $noteModel->update($validated);

        return back()->with('success', 'Note modifiée.');
    }

    /**
     * Supprimer une note.
     */
    public function destroyNote(
        string $projet,
        string $possibilite,
        string $note
    ): RedirectResponse {
        $possibiliteModel = $this->trouverPossibilite(
            $projet,
            $possibilite
        );

        $noteModel = NotePreparation::where(
            'possibilite_projet_id',
            $possibiliteModel->id
        )->findOrFail($note);

        $noteModel->delete();

        return back()->with('success', 'Note supprimée.');
    }

    /**
     * Retrouver une possibilité appartenant au projet.
     */
    private function trouverPossibilite(
        string|int $projet,
        string|int $possibilite
    ): PossibiliteProjet {
        $projetModel = Projet::findOrFail($projet);

        return PossibiliteProjet::where(
            'projet_id',
            $projetModel->id
        )->findOrFail($possibilite);
    }

    /**
     * Retrouver une catégorie appartenant à la possibilité.
     */
    private function trouverCategorie(
        PossibiliteProjet $possibilite,
        string|int $categorie
    ): CategoriePreparation {
        return CategoriePreparation::where(
            'possibilite_projet_id',
            $possibilite->id
        )->findOrFail($categorie);
    }

    /**
     * Retrouver un élément appartenant à la catégorie.
     */
    private function trouverElement(
        CategoriePreparation $categorie,
        string|int $element
    ): ElementPreparation {
        return ElementPreparation::where(
            'categorie_preparation_id',
            $categorie->id
        )->findOrFail($element);
    }
}
