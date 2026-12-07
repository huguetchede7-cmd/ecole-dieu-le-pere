<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mentions l&#233;gales</title>
</head>
<body style="margin:0; background:#f4f6f9; font-family:Arial, sans-serif; color:#333;">

@php
    $ecole = \App\Models\Parametre::ecole();
    $retour = session('utilisateur_id') ? '/admin/dashboard' : '/login';
@endphp

<div style="max-width:760px; margin:30px auto; padding:0 16px;">

    <div style="background:white; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08); padding:32px;">

        <p style="font-size:12px; color:#888; margin:0 0 2px; text-align:center; letter-spacing:1px;">R&#201;PUBLIQUE DU B&#201;NIN</p>
        <h1 style="font-size:20px; color:#1a73e8; margin:0 0 4px; text-align:center;">{{ $ecole['nom'] }}</h1>
        <p style="font-size:15px; font-weight:700; margin:12px 0 28px; text-align:center;">MENTIONS L&#201;GALES</p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">1. Identit&#233; de l'&#233;cole</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;"><strong>Nom :</strong> {{ $ecole['nom'] }}</p>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;"><strong>Autorit&#233; de tutelle :</strong> {{ $ecole['ministere'] }}</p>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;"><strong>Autorisation :</strong> N&#176; {{ $ecole['autorisation'] }}</p>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;"><strong>Adresse :</strong> BP {{ $ecole['bp'] }}</p>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;"><strong>T&#233;l&#233;phone :</strong> {{ $ecole['telephone'] }}</p>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;"><strong>E-mail :</strong> {{ $ecole['email'] }}</p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">2. Responsable de la publication</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;"><span style="background:#fff3b0; padding:1px 6px; border-radius:4px;">&#192; compl&#233;ter : nom et fonction du responsable</span></p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">3. &#201;diteur et d&#233;veloppeur du logiciel</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;"><span style="background:#fff3b0; padding:1px 6px; border-radius:4px;">&#192; compl&#233;ter : nom de l'&#233;diteur ou du d&#233;veloppeur</span></p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">4. H&#233;bergement</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;"><span style="background:#fff3b0; padding:1px 6px; border-radius:4px;">&#192; compl&#233;ter : nom et adresse de l'h&#233;bergeur</span></p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">5. Acc&#232;s au logiciel</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">Ce logiciel est r&#233;serv&#233; au personnel autoris&#233; de l'&#233;cole. Son utilisation est encadr&#233;e par le <a href="/conditions" style="color:#1a73e8;">r&#232;glement d'utilisation</a>.</p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">6. Propri&#233;t&#233; intellectuelle</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">Le logo de l'&#233;cole, la structure du logiciel et ses contenus sont prot&#233;g&#233;s. Toute reproduction ou utilisation sans l'autorisation de la direction est interdite.</p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">7. Donn&#233;es personnelles</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">Le traitement des donn&#233;es personnelles est d&#233;crit dans la <a href="/politique-confidentialite" style="color:#1a73e8;">politique de confidentialit&#233;</a>.</p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">8. Contact</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">Pour toute question, vous pouvez contacter la direction de l'&#233;cole par t&#233;l&#233;phone au {{ $ecole['telephone'] }} ou par e-mail &#224; {{ $ecole['email'] }}.</p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">9. Droit applicable</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">Les pr&#233;sentes mentions l&#233;gales sont soumises au droit b&#233;ninois.</p>

        <div style="margin-top:28px;">
            <a href="{{ $retour }}" style="color:#1a73e8; text-decoration:none; font-size:14px;">&#8592; Retour</a>
        </div>

    </div>

</div>

</body>
</html>
