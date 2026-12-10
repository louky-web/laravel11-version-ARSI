<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Certificate;

class CertificatePolicy
{
    // Est-ce que l'utilisateur peut réclamer ce certificat ?
    public function claim(User $user, Certificate $certificate)
    {
        // 1. Seul un étudiant peut réclamer
        if (!$user->hasRole('student') || !$user->student) {
            return false;
        }

        // 2. Il doit avoir assez de points
        if ($user->student->score < $certificate->min_score) {
            return false;
        }

        // 3. Il ne doit pas déjà l'avoir réclamé (vérification via la table pivot)
        $alreadyClaimed = \Illuminate\Support\Facades\DB::table('student_certificates')
            ->where('student_id', $user->student->id)
            ->where('certificate_id', $certificate->id)
            ->exists();

        return !$alreadyClaimed;
    }
}