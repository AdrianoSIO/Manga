<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ElementPreparation extends Model
{
    protected $table = 'elements_preparation';

    protected $fillable = [
        'categorie_preparation_id',
        'nom',
        'description',
        'termine',
        'ordre',
    ];

    protected $casts = [
        'termine' => 'boolean',
    ];

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(CategoriePreparation::class);
    }
}
