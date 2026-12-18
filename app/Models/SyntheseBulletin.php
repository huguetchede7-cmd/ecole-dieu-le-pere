<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SyntheseBulletin extends Model
{
    protected $fillable = [
        'eleve_id',
        'evaluation_id',
        'assiduite',
        'discipline',
        'defauts',
        'qualites',
        'analyse_enseignant',
        'analyse_parent',
    ];

    public function eleve()
    {
        return $this->belongsTo(Eleve::class);
    }

    public function evaluation()
    {
        return $this->belongsTo(Evaluation::class);
    }
}