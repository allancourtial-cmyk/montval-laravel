<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Remontee extends Model
{
    protected $table = 'remontees';

    protected $fillable = [
        'code', 'projet_id', 'type', 'debit', 'longueur', 'denivele',
        'diametre_cable', 'nb_pylones', 'cout_prevu', 'cout_reel',
    ];

    public function projet(): BelongsTo
    {
        return $this->belongsTo(Projet::class);
    }

    // LE calcul, écrit une seule fois ici
    public function capaciteJournaliere(int $heures = 8): int
    {
        return $this->debit * $heures;
    }
}
