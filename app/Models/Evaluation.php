<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = ['numero', 'mois', 'annee_scolaire'];

    public function notes()
    {
        return $this->hasMany(Note::class);
    }
}