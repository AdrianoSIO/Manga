<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoriePreparation extends Model
{
    protected $table = 'categories_preparation';

    protected $fillable = [
        'possibilite_projet_id',
        'nom',
        'ordre',
    ];

    public function possibiliteProjet(): BelongsTo
    {
        return $this->belongsTo(PossibiliteProjet::class);
    }

    public function elements(): HasMany
    {
        return $this->hasMany(ElementPreparation::class)
            ->orderBy('ordre')
            ->orderBy('id');
    }
}
