<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotePreparation extends Model
{
    protected $table = 'notes_preparation';

    protected $fillable = [
        'possibilite_projet_id',
        'contenu',
    ];

    public function possibiliteProjet(): BelongsTo
    {
        return $this->belongsTo(PossibiliteProjet::class);
    }
}
