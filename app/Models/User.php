<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * Le champ utilisé pour l'authentification (username au lieu de email)
     */
    protected $fillable = [
        'username', 'fullname', 'password', 'role', 'commune',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed'];

    // Relation : un user peut créer plusieurs projets
    public function projets()
    {
        return $this->hasMany(Projet::class);
    }

    // Relation : logs
    public function logs()
    {
        return $this->hasMany(SystemLog::class);
    }

    // Helper : vérifier le rôle
    public function isAdmin(): bool
    {
        return $this->role === 'Admin';
    }

    public function canModify(): bool
    {
        return in_array($this->role, ['Admin', 'Modification']);
    }

    public function isExecution(): bool
    {
        return $this->role === 'Exécution';
    }

    /**
     * Calcule l'indice d'infrastructure d'une commune.
     * (Utilisé dans les vues Blade via helper)
     */
    public static function scoreCommune(Commune $c): int
    {
        return min(100, (int)(($c->mosques * 1.5) + ($c->hospitals * 6) + ($c->ports * 18)));
    }
}
