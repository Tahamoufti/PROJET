<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projet extends Model
{
    protected $fillable = [
        'commune_id', 'user_id', 'type', 'title', 'description', 'status',
    ];

    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isValide(): bool
    {
        return $this->status === 'Validé';
    }
}
