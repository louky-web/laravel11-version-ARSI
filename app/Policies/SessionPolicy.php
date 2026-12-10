<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Session;

class SessionPolicy
{
    // Est-ce que l'utilisateur peut modifier (faire l'appel) sur cette séance ?
    public function update(User $user, Session $session)
    {
        // L'admin peut tout modifier
        if ($user->hasRole('admin')) {
            return true;
        }

        // Le professeur peut modifier UNIQUEMENT ses propres séances
        if ($user->hasRole('professor')) {
            return $session->professor_id === $user->professor->id;
        }

        // Les étudiants ne peuvent pas modifier
        return false;
    }
}