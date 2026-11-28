
<?php

use App\Http\Controllers\AchatMangaController;
use App\Http\Controllers\PreparationController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\MangaController;
use App\Http\Controllers\ObjetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\TomeController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Collection
    |--------------------------------------------------------------------------
    */

    Route::get('/', [CollectionController::class, 'index'])
        ->name('collection.index');

    Route::get('/collection/{manga}', [CollectionController::class, 'show'])
        ->name('collection.show');

    Route::patch(
        '/collection/{manga}/terminee',
        [CollectionController::class, 'toggleTerminee']
    )->name('collection.toggle-terminee');

    /*
    |--------------------------------------------------------------------------
    | Tomes
    |--------------------------------------------------------------------------
    */

    Route::get('/tomes/create', [TomeController::class, 'create'])
        ->name('tomes.create');

    Route::post('/tomes', [TomeController::class, 'store'])
        ->name('tomes.store');

    Route::delete('/tomes/{tome}', [TomeController::class, 'destroy'])
        ->name('tomes.destroy');

    /*
    |--------------------------------------------------------------------------
    | Licences
    |--------------------------------------------------------------------------
    */

    Route::get('/licences/create', [MangaController::class, 'create'])
        ->name('mangas.create');

    Route::post('/licences', [MangaController::class, 'store'])
        ->name('mangas.store');

    /*
    |--------------------------------------------------------------------------
    | Wishlist
    |--------------------------------------------------------------------------
    */

    Route::get('/wishlist', [ObjetController::class, 'index'])
        ->name('objets.index');

    Route::get('/wishlist/create', [ObjetController::class, 'create'])
        ->name('objets.create');

    Route::post('/wishlist', [ObjetController::class, 'store'])
        ->name('objets.store');

    Route::get('/wishlist/{objet}/edit', [ObjetController::class, 'edit'])
        ->name('objets.edit');

    Route::patch('/wishlist/{objet}', [ObjetController::class, 'update'])
        ->name('objets.update');

    Route::delete('/wishlist/{objet}', [ObjetController::class, 'destroy'])
        ->name('objets.destroy');

    /*
    |--------------------------------------------------------------------------
    | Achats manga
    |--------------------------------------------------------------------------
    */

    Route::get('/achats-manga', [AchatMangaController::class, 'index'])
        ->name('achats.index');

    Route::get('/achats-manga/ajouter', [AchatMangaController::class, 'create'])
        ->name('achats.create');

    Route::post('/achats-manga', [AchatMangaController::class, 'store'])
        ->name('achats.store');

    Route::get(
        '/achats-manga/licence/{manga}',
        [AchatMangaController::class, 'show']
    )->name('achats.show');

    Route::post(
        '/achats-manga/{tomeRecherche}/offres',
        [AchatMangaController::class, 'storeOffre']
    )->name('achats.offres.store');

    Route::delete(
        '/achats-manga/offres/{offre}',
        [AchatMangaController::class, 'destroyOffre']
    )->name('achats.offres.destroy');

    Route::post(
        '/achats-manga/{tomeRecherche}/acheter',
        [AchatMangaController::class, 'acheter']
    )->name('achats.acheter');

    Route::delete(
        '/achats-manga/{tomeRecherche}',
        [AchatMangaController::class, 'destroy']
    )->name('achats.destroy');

    /*
    |--------------------------------------------------------------------------
    | Types de projet
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/projets/types',
        [ProjetController::class, 'storeType']
    )->name('projets.types.store');

    Route::delete(
        '/projets/types/{typeProjet}',
        [ProjetController::class, 'destroyType']
    )->name('projets.types.destroy');

    /*
    |--------------------------------------------------------------------------
    | Projets
    |--------------------------------------------------------------------------
    */

    Route::get('/projets', [ProjetController::class, 'index'])
        ->name('projets.index');

    Route::get('/projets/creer', [ProjetController::class, 'create'])
        ->name('projets.create');

    Route::post('/projets', [ProjetController::class, 'store'])
        ->name('projets.store');

   
    /*
    |--------------------------------------------------------------------------
    | Préparation des possibilités
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/projets/{projet}/possibilites/{possibilite}/preparation',
        [PreparationController::class, 'index']
    )->name('projets.checklist.index');

    // Catégories de préparation
    Route::post(
        '/projets/{projet}/possibilites/{possibilite}/preparation/categories',
        [PreparationController::class, 'storeCategorie']
    )->name('projets.checklist.categories.store');

    Route::patch(
        '/projets/{projet}/possibilites/{possibilite}/preparation/categories/{categorie}',
        [PreparationController::class, 'updateCategorie']
    )->name('projets.checklist.categories.update');

    Route::delete(
        '/projets/{projet}/possibilites/{possibilite}/preparation/categories/{categorie}',
        [PreparationController::class, 'destroyCategorie']
    )->name('projets.checklist.categories.destroy');

    // Éléments de préparation
    Route::post(
        '/projets/{projet}/possibilites/{possibilite}/preparation/categories/{categorie}/elements',
        [PreparationController::class, 'storeElement']
    )->name('projets.checklist.elements.store');

    Route::patch(
        '/projets/{projet}/possibilites/{possibilite}/preparation/categories/{categorie}/elements/{element}',
        [PreparationController::class, 'updateElement']
    )->name('projets.checklist.elements.update');

    Route::patch(
        '/projets/{projet}/possibilites/{possibilite}/preparation/categories/{categorie}/elements/{element}/toggle',
        [PreparationController::class, 'toggleElement']
    )->name('projets.checklist.elements.toggle');

    Route::delete(
        '/projets/{projet}/possibilites/{possibilite}/preparation/categories/{categorie}/elements/{element}',
        [PreparationController::class, 'destroyElement']
    )->name('projets.checklist.elements.destroy');

    // Notes de préparation
    Route::post(
        '/projets/{projet}/possibilites/{possibilite}/preparation/notes',
        [PreparationController::class, 'storeNote']
    )->name('projets.checklist.notes.store');

    Route::patch(
        '/projets/{projet}/possibilites/{possibilite}/preparation/notes/{note}',
        [PreparationController::class, 'updateNote']
    )->name('projets.checklist.notes.update');

    Route::delete(
        '/projets/{projet}/possibilites/{possibilite}/preparation/notes/{note}',
        [PreparationController::class, 'destroyNote']
    )->name('projets.checklist.notes.destroy');

    /*
    |--------------------------------------------------------------------------
    | Détail et modification des projets
    |--------------------------------------------------------------------------
    */

    Route::get('/projets/{projet}', [ProjetController::class, 'show'])
        ->name('projets.show');

    Route::get(
        '/projets/{projet}/modifier',
        [ProjetController::class, 'edit']
    )->name('projets.edit');

    Route::patch(
        '/projets/{projet}',
        [ProjetController::class, 'update']
    )->name('projets.update');

    Route::delete(
        '/projets/{projet}',
        [ProjetController::class, 'destroy']
    )->name('projets.destroy');

    /*
    |--------------------------------------------------------------------------
    | Possibilités
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/projets/{projet}/possibilites',
        [ProjetController::class, 'storePossibilite']
    )->name('projets.possibilites.store');

    Route::get(
        '/projets/{projet}/possibilites/{possibilite}/modifier',
        [ProjetController::class, 'editPossibilite']
    )->name('projets.possibilites.edit');

    Route::patch(
        '/projets/{projet}/possibilites/{possibilite}',
        [ProjetController::class, 'updatePossibilite']
    )->name('projets.possibilites.update');

    Route::delete(
        '/projets/{projet}/possibilites/{possibilite}',
        [ProjetController::class, 'destroyPossibilite']
    )->name('projets.possibilites.destroy');

    /*
    |--------------------------------------------------------------------------
    | Catégories de projet (budget)
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/projets/{projet}/possibilites/{possibilite}/categories',
        [ProjetController::class, 'storeCategorie']
    )->name('projets.categories.store');

    Route::delete(
        '/projets/{projet}/possibilites/{possibilite}/categories/{categorie}',
        [ProjetController::class, 'destroyCategorie']
    )->name('projets.categories.destroy');

    /*
    |--------------------------------------------------------------------------
    | Éléments de projet (budget)
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/projets/{projet}/possibilites/{possibilite}/categories/{categorie}/elements',
        [ProjetController::class, 'storeElement']
    )->name('projets.elements.store');

    Route::patch(
        '/projets/{projet}/possibilites/{possibilite}/categories/{categorie}/elements/{element}',
        [ProjetController::class, 'updateElement']
    )->name('projets.elements.update');

    Route::patch(
        '/projets/{projet}/possibilites/{possibilite}/categories/{categorie}/elements/{element}/selection',
        [ProjetController::class, 'toggleElement']
    )->name('projets.elements.toggle');

    Route::delete(
        '/projets/{projet}/possibilites/{possibilite}/categories/{categorie}/elements/{element}',
        [ProjetController::class, 'destroyElement']
    )->name('projets.elements.destroy');

    /*
    |--------------------------------------------------------------------------
    | Profil
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return redirect()->route('collection.index');
})
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__.'/auth.php';
