@extends('layouts.app')

@section('title', 'Mon mot de passe')

@section('page_title', 'Mon mot de passe')

@section('content')

    <div style="max-width: 520px;">

        @if(session('success'))
            <div style="background: #e6f4ea; color: #1e7e34; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: #fdecea; color: #c62828; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">

            <form method="POST" action="/admin/mot-de-passe">
                @csrf
                @method('PUT')

                <div>
                    <label for="mot_de_passe_actuel" style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">Mot de passe actuel</label>
                    <input type="password" id="mot_de_passe_actuel" name="mot_de_passe_actuel" autocomplete="current-password" required
                        style="width: 100%; padding: 10px 14px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; box-sizing: border-box;">
                </div>

                <div style="margin-top: 20px;">
                    <label for="nouveau_mot_de_passe" style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">Nouveau mot de passe (8 caract&#232;res minimum)</label>
                    <input type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" autocomplete="new-password" required minlength="8"
                        style="width: 100%; padding: 10px 14px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; box-sizing: border-box;">
                </div>

                <div style="margin-top: 20px;">
                    <label for="nouveau_mot_de_passe_confirmation" style="display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px;">Confirmer le nouveau mot de passe</label>
                    <input type="password" id="nouveau_mot_de_passe_confirmation" name="nouveau_mot_de_passe_confirmation" autocomplete="new-password" required minlength="8"
                        style="width: 100%; padding: 10px 14px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; box-sizing: border-box;">
                </div>

                <button type="submit"
                    style="margin-top: 24px; background: #1a73e8; color: white; border: none; padding: 11px 24px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer;">
                    Changer mon mot de passe
                </button>
            </form>
        </div>
    </div>

@endsection
