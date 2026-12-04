<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    protected $table = 'utilisateurs';

    protected $fillable = [
        'nom',
        'prenom',
        'civilite',
        'email',
        'mot_de_passe',
        'role',
        'statut',
        'telephone',
        'conditions_acceptees_le'
    ];

    protected $hidden = [
        'mot_de_passe'
    ];
        // Classe confiée à cet enseignant (une seule)
    public function classe()
    {
        return $this->hasOne(Classe::class, 'enseignant_id');
    }

    // Messages reçus par cet utilisateur
public function messages()
{
    return $this->hasMany(Message::class, 'destinataire_id');
}

// Nombre de messages non lus
public function messagesNonLus()
{
    return $this->messages()->whereNull('lu_le')->count();
}

}