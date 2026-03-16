<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',        
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ── Relation : un User a plusieurs Notes ──
    public function notes(): HasMany      
    {
        return $this->hasMany(Note::class);
    }

    // ── Methode : verifier si l'utilisateur est admin ──
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // ── Methode : calculer la moyenne de l'etudiant ──
    public function moyenne(): float|null
    {
        return $this->notes()->avg('note');
    }
}