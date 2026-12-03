<?php

namespace App\Console\Commands;

use App\Models\Remontee;
use Illuminate\Console\Command;

class RemonteeCapacite extends Command
{
    protected $signature = 'remontee:capacite {code} {--heures=8}';
    protected $description = 'Affiche la capacité journalière d\'une remontée';

    public function handle(): int
    {
        $remontee = Remontee::where('code', $this->argument('code'))->first();

        if (! $remontee) {
            $this->error('Remontée introuvable.');
            return self::FAILURE;
        }

        $heures = (int) $this->option('heures');
        $capacite = number_format($remontee->capaciteJournaliere($heures), 0, ',', ' ');

        $this->line("{$remontee->code} - {$remontee->type} : {$capacite} personnes/jour ({$heures} h)");
        return self::SUCCESS;
    }
}
