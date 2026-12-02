@extends('layouts.app')

@section('title', 'Message')
@section('page_title', 'Message')

@section('content')

<a href="{{ route('admin.messages.index') }}" style="color:#1a73e8; text-decoration:none; font-size:14px;">← Retour aux messages</a>

<div style="background:white; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.06); padding:24px; margin-top:16px; max-width:800px;">
    <h2 style="font-size:18px; color:#333; margin-bottom:8px;">{{ $message->sujet }}</h2>

    <p style="font-size:13px; color:#888; margin-bottom:20px;">
        De : {{ $message->expediteur ? $message->expediteur->prenom . ' ' . $message->expediteur->nom : 'Système' }}
        · {{ $message->created_at->format('d/m/Y à H:i') }}
    </p>

    <div style="font-size:14px; color:#444; line-height:1.6; white-space:pre-line;">{{ $message->contenu }}</div>
</div>

@endsection