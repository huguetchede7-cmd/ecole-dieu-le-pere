@extends('layouts.app')

@section('title', 'Messages')
@section('page_title', 'Mes messages')

@section('content')

<div style="background:white; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.06); overflow:hidden;">
<table style="width:100%; border-collapse:collapse;">
    <thead>
        <tr style="background:#f8f9fa;">
            <th style="padding:14px 20px; text-align:left; font-size:13px; color:#666; font-weight:600;">De</th>
            <th style="padding:14px 20px; text-align:left; font-size:13px; color:#666; font-weight:600;">Sujet</th>
            <th style="padding:14px 20px; text-align:left; font-size:13px; color:#666; font-weight:600;">Date</th>
        </tr>
    </thead>
    <tbody>
        @forelse($messages as $message)
        <tr style="border-top:1px solid #f0f0f0; {{ $message->lu_le ? '' : 'background:#f3f8ff;' }}">
            <td style="padding:14px 20px; font-size:14px; color:#555;">
                {{ $message->expediteur ? $message->expediteur->prenom . ' ' . $message->expediteur->nom : 'Système' }}
            </td>
            <td style="padding:14px 20px; font-size:14px;">
                <a href="{{ route('admin.messages.show', $message->id) }}" style="color:#1a73e8; text-decoration:none; {{ $message->lu_le ? '' : 'font-weight:700;' }}">
                    {{ $message->sujet }}
                </a>
            </td>
            <td style="padding:14px 20px; font-size:14px; color:#555;">{{ $message->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="3" style="padding:40px; text-align:center; color:#999; font-size:14px;">Aucun message.</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

@endsection