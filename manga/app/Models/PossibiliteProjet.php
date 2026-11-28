<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PossibiliteProjet extends Model
{
    protected $fillable = [
        'projet_id',
        'nom',
        'description',
        'statut',
    ];

    /**
     * Projet auquel appartient cette possibilité.
     */
    public function projet(): BelongsTo
    {
        return $this->belongsTo(Projet::class);
    }

    /**
     * Catégories utilisées pour la comparaison des possibilités.
     */
    public function categories(): HasMany
    {
        return $this->hasMany(CategorieProjet::class);
    }

    /**
     * Budget associé à cette possibilité.
     */
    public function budget(): HasOne
    {
        return $this->hasOne(
            BudgetPossibilite::class,
            'possibilite_id',
            'id'
        );
    }

    /**
     * Catégories de préparation de cette possibilité.
     */
    public function categoriesPreparation(): HasMany
    {
        return $this->hasMany(CategoriePreparation::class)
            ->orderBy('ordre')
            ->orderBy('id');
    }

    /**
     * Notes libres de préparation de cette possibilité.
     */
    public function notesPreparation(): HasMany
    {
        return $this->hasMany(NotePreparation::class)
            ->orderBy('id');
    }

    /**
     * Tous les éléments de préparation de cette possibilité.
     */
    public function elementsPreparation(): HasManyThrough
{
    return $this->hasManyThrough(
        ElementPreparation::class,
        CategoriePreparation::class,
        'possibilite_projet_id',
        'categorie_preparation_id',
        'id',
        'id'
    );
}
}
