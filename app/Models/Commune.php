<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commune extends Model
{
    protected $fillable = ['name', 'region', 'mosques', 'hospitals', 'ports'];

    public function projets()
    {
        return $this->hasMany(Projet::class);
    }

    /**
     * Score d'infrastructure calculé (0-100)
     */
    public function getScoreAttribute(): int
    {
        return min(100, (int)(($this->mosques * 1.5) + ($this->hospitals * 6) + ($this->ports * 18)));
    }

    /**
     * Couleur du score pour les vues Blade
     */
    public function getScoreColorAttribute(): string
    {
        $score = $this->score;
        if ($score >= 70) return 'good';
        if ($score >= 40) return 'warn';
        return 'bad';
    }
}
