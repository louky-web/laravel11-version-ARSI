<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'session_id',
        'status', // present, late, absent, cancelled
        'arrival_time',
        'points_earned',
        'previous_hash',
        'record_hash',
        'hashed_at'
    ];

    protected $casts = [
        'arrival_time' => 'datetime',
        'points_earned' => 'integer',
        'hashed_at' => 'datetime'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function session()
    {
        return $this->belongsTo(Session::class);
    }

    /**
     * Phrase d'amorçage de la chaîne (bloc "genèse").
     */
    public const CHAIN_GENESIS = 'GENESIS-IIT-ATTENDANCE-CHAIN-2026';

    /**
     * Reconstruit la chaîne de caractères exacte qui sert à calculer
     * record_hash, à partir des données ACTUELLEMENT stockées sur cette
     * ligne. Utilisé aussi bien pour calculer le hash (à l'écriture) que
     * pour le vérifier (à la lecture) — les deux utilisent la même formule.
     */
    public function buildHashPayload(string $previousHash): string
    {
        $hashedAt = $this->hashed_at ? $this->hashed_at->toISOString() : now()->toISOString();

        return $previousHash . '|' .
            $this->student_id . '|' .
            $this->session_id . '|' .
            $this->status . '|' .
            $hashedAt;
    }

    /**
     * Parcourt toute la chaîne de présences et retourne un rapport
     * d'intégrité complet.
     */
    public static function verifyChain(): array
    {
        $records = static::whereNotNull('record_hash')
            ->orderBy('hashed_at', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $expectedPrevious = hash('sha256', self::CHAIN_GENESIS);
        $anomalies = [];

        foreach ($records as $record) {
            $issues = [];

            if ($record->previous_hash !== $expectedPrevious) {
                $issues[] = 'Chaînon rompu (previous_hash inattendu)';
            }

            $recomputed = hash('sha256', $record->buildHashPayload($record->previous_hash));
            if ($recomputed !== $record->record_hash) {
                $issues[] = 'Données altérées (hash ne correspond plus)';
            }

            if (!empty($issues)) {
                $anomalies[] = [
                    'attendance_id' => $record->id,
                    'student_id' => $record->student_id,
                    'session_id' => $record->session_id,
                    'issues' => $issues,
                ];
            }

            $expectedPrevious = $record->record_hash;
        }

        return [
            'total_checked' => $records->count(),
            'anomalies' => $anomalies,
            'is_valid' => empty($anomalies),
        ];
    }
}