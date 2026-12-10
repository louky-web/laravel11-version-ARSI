<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles; // <--- IMPORT DU TRAIT SPATIE

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles; // <--- UTILISATION DU TRAIT

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // student, professor, admin
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Relations
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function professor()
    {
        return $this->hasOne(Professor::class);
    }

    // Méthodes utilitaires existantes (basées sur l'ancienne colonne 'role')
    public function isStudent()
    {
        return $this->role === 'student';
    }

    public function isProfessor()
    {
        return $this->role === 'professor';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}