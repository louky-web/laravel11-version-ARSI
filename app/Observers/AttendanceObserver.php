<?php

namespace App\Observers;

use App\Models\Attendance;

class AttendanceObserver
{
    /**
     * S'exécute juste avant chaque sauvegarde d'une présence.
     * La logique de hachage (Blockchain) a été retirée.
     */
    public function saving(Attendance $attendance): void
    {
        // Le code qui calculait previous_hash et record_hash a été supprimé.
        // La présence est maintenant sauvegardée normalement dans la base de données.
    }
}