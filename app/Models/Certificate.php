<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'min_score',
        'type',
        'category',
        'provider',
        'level',
        'duration',
        'color',
        'skills',
        'utility',
        'career_benefits',
        'external_url',
        'icon',
        'is_active'
    ];

    protected $casts = [
        'min_score' => 'integer',
        'is_active' => 'boolean'
    ];

    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_certificates')
                    ->withTimestamps();
    }

    /**
     * Tous les certificats (internes ET externes) se débloquent
     * de la même façon : selon le score cumulé de l'étudiant.
     */
    public function isUnlockedFor($student)
    {
        return $student->score >= $this->min_score;
    }

    public function isInternal(): bool
    {
        return $this->type === 'interne';
    }

    public function isExternal(): bool
    {
        return $this->type === 'externe';
    }

    /**
     * Retourne la liste des compétences sous forme de tableau.
     */
    public function getSkillsListAttribute(): array
    {
        if (empty($this->skills)) {
            return [];
        }

        return array_map('trim', explode(',', $this->skills));
    }

    /**
     * ⚠️ NOUVEAU : Crée un attribut virtuel "badge" pour la vue
     * qui regroupe la couleur, le niveau et l'icône.
     */
    public function getBadgeAttribute(): array
    {
        return [
            'color' => $this->color ?? '#4F46E5', // Couleur par défaut (indigo)
            'label' => $this->level ?? 'Certificat', // Niveau (ex: Débutant, Expert)
            'icon'  => $this->icon ?? 'fa-certificate', // Icône FontAwesome
        ];
    }
}