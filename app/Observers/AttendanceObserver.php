<?php

namespace App\Observers;

use App\Models\Attendance;

class AttendanceObserver
{
    /**
     * S'exécute juste avant CHAQUE sauvegarde (création OU modification)
     * d'une présence faite via l'application (Eloquent). Une modification
     * directe en base (SQL brut, phpMyAdmin) NE PASSE PAS par ici — c'est
     * précisément ce qui permet de la détecter ensuite à la vérification.
     */
    public function saving(Attendance $attendance): void
    {
        $lastHash = Attendance::whereNotNull('record_hash')
            ->orderBy('hashed_at', 'desc')
            ->orderBy('id', 'desc')
            ->value('record_hash');

        $previousHash = $lastHash ?? hash('sha256', Attendance::CHAIN_GENESIS);

        $attendance->hashed_at = now();
        $attendance->previous_hash = $previousHash;
        $attendance->record_hash = hash('sha256', $attendance->buildHashPayload($previousHash));
    }
}