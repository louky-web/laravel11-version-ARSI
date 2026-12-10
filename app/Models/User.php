<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles; // <--- 1. IMPORT DU TRAIT SPATIE

class User extends Authenticatable
{
    // 2. AJOUT DU TRAIT HasRoles ICI
    use HasFactory, Notifiable, HasRoles;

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

    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function professor()
    {
        return $this->hasOne(Professor::class);
    }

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