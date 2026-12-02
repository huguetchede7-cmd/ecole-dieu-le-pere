<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
// Boîte de réception : les messages de la personne connectée, les plus récents d'abord
public function index()
{
    $messages = Message::where('destinataire_id', session('utilisateur_id'))
        ->with('expediteur')
        ->latest()
        ->get();

    return view('admin.messages.index', compact('messages'));
}

// Ouvrir un message et le marquer comme lu
public function show(Message $message)
{
    // On ne peut lire que ses propres messages
    if ($message->destinataire_id !== session('utilisateur_id')) {
        abort(403);
    }

    if (!$message->lu_le) {
        $message->update(['lu_le' => now()]);
    }

    return view('admin.messages.show', compact('message'));
}
}
