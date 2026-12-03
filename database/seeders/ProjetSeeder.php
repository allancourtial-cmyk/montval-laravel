<?php

namespace Database\Seeders;

use App\Models\Projet;
use Illuminate\Database\Seeder;

class ProjetSeeder extends Seeder
{
    public function run(): void
    {
        $aiguille = Projet::create([
            'nom' => 'Aiguille blanche',
            'date_debut_prevue' => '2025-04-01', 'date_debut_reelle' => '2025-04-15',
            'date_fin_prevue' => '2026-11-30', 'date_fin_reelle' => null,
        ]);
        $aiguille->remontees()->createMany([
            ['code' => 'ABS3', 'type' => 'Sièges fixes 6 places', 'debit' => 2600, 'longueur' => 1450, 'denivele' => 380, 'diametre_cable' => 52.00, 'nb_pylones' => 14, 'cout_prevu' => 3200000, 'cout_reel' => 3350000],
            ['code' => 'ABS2', 'type' => 'Télésiège débrayable 4 places', 'debit' => 1250, 'longueur' => 1100, 'denivele' => 260, 'diametre_cable' => 48.00, 'nb_pylones' => 11, 'cout_prevu' => 2100000, 'cout_reel' => null],
        ]);

        $chamois = Projet::create([
            'nom' => 'Les Chamois',
            'date_debut_prevue' => '2026-05-01', 'date_debut_reelle' => null,
            'date_fin_prevue' => '2027-10-31', 'date_fin_reelle' => null,
        ]);
        $chamois->remontees()->createMany([
            ['code' => 'CHA1', 'type' => 'Télécabine 8 places', 'debit' => 3000, 'longueur' => 1800, 'denivele' => 450, 'diametre_cable' => 54.00, 'nb_pylones' => 16, 'cout_prevu' => 5400000, 'cout_reel' => null],
            ['code' => 'CHA2', 'type' => 'Téléski', 'debit' => 900, 'longueur' => 600, 'denivele' => 120, 'diametre_cable' => 30.00, 'nb_pylones' => 7, 'cout_prevu' => 650000, 'cout_reel' => null],
            ['code' => 'CHA3', 'type' => 'Tapis roulant', 'debit' => 600, 'longueur' => 120, 'denivele' => 15, 'diametre_cable' => 20.00, 'nb_pylones' => 0, 'cout_prevu' => 180000, 'cout_reel' => null],
        ]);

        $lac = Projet::create([
            'nom' => 'Lac Bleu',
            'date_debut_prevue' => '2027-03-01', 'date_debut_reelle' => null,
            'date_fin_prevue' => '2028-06-30', 'date_fin_reelle' => null,
        ]);
        $lac->remontees()->create([
            'code' => 'LAC1', 'type' => 'Télésiège fixe 3 places', 'debit' => 1800, 'longueur' => 900, 'denivele' => 210, 'diametre_cable' => 40.00, 'nb_pylones' => 9, 'cout_prevu' => 1500000, 'cout_reel' => null,
        ]);

        // Projet sans remontée : il pourra être supprimé (test de la règle)
        Projet::create([
            'nom' => 'Projet test vide',
            'date_debut_prevue' => '2028-01-01', 'date_fin_prevue' => '2028-12-31',
        ]);
    }
}
