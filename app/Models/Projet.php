<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Projet extends Model
{
    protected $table = 'projets';

    protected $fillable = [
        'nom', 'date_debut_prevue', 'date_debut_reelle',
        'date_fin_prevue', 'date_fin_reelle',
    ];

    protected $casts = [
        'date_debut_prevue' => 'date',
        'date_debut_reelle' => 'date',
        'date_fin_prevue'   => 'date',
        'date_fin_reelle'   => 'date',
    ];

    public function remontees(): HasMany
    {
        return $this->hasMany(Remontee::class);
    }

    public function peutEtreSupprime(): bool
    {
        return $this->remontees()->count() === 0;
    }
}
