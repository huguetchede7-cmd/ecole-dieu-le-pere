<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Politique de confidentialit&#233;</title>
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
        <p style="font-size:15px; font-weight:700; margin:12px 0 28px; text-align:center;">POLITIQUE DE CONFIDENTIALIT&#201;</p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">1. Responsable du traitement</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">Le responsable du traitement des donn&#233;es est <strong>{{ $ecole['nom'] }}</strong>, BP {{ $ecole['bp'] }}. T&#233;l&#233;phone : {{ $ecole['telephone'] }}. E-mail : {{ $ecole['email'] }}.</p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">2. D&#233;l&#233;gu&#233; &#224; la protection des donn&#233;es</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;"><span style="background:#fff3b0; padding:1px 6px; border-radius:4px;">&#192; compl&#233;ter : nom et contact du d&#233;l&#233;gu&#233; &#224; la protection des donn&#233;es, s'il est d&#233;sign&#233;</span></p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">3. D&#233;claration aupr&#232;s de l'APDP</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">Le traitement des donn&#233;es personnelles de ce logiciel est soumis &#224; une d&#233;claration pr&#233;alable aupr&#232;s de l'Autorit&#233; de protection des donn&#233;es personnelles (APDP) du B&#233;nin, conform&#233;ment au Code du num&#233;rique (loi n&#176; 2017-20).</p>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;"><span style="background:#fff3b0; padding:1px 6px; border-radius:4px;">&#192; compl&#233;ter : r&#233;f&#233;rence ou date de la d&#233;claration APDP, une fois faite</span></p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">4. Donn&#233;es collect&#233;es</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;"><strong>Sur les &#233;l&#232;ves :</strong></p>
        <ul style="font-size:14px; line-height:1.7; margin:0 0 10px; padding-left:22px;">
            <li>identit&#233; : matricule, nom, pr&#233;noms, sexe, date et lieu de naissance, adresse, photo ;</li>
            <li>parents ou tuteurs : nom et num&#233;ro de contact ;</li>
            <li>scolarit&#233; : inscription, classe, notes, bulletins, d&#233;cision de passage, absences et motifs, plaintes ;</li>
            <li>finances : paiements, re&#231;us, soldes.</li>
        </ul>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;"><strong>Sur le personnel :</strong> nom, pr&#233;noms, civilit&#233;, adresse e-mail, t&#233;l&#233;phone, r&#244;le, mot de passe (jamais conserv&#233; en clair) et date d'acceptation du r&#232;glement d'utilisation.</p>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;"><strong>Donn&#233;es de fonctionnement :</strong> journaux des consultations d'&#233;preuves, des corrections de notes et des paiements, avec l'auteur, la date et l'heure.</p>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">Les motifs d'absence peuvent parfois mentionner une raison de sant&#233;. Ils sont r&#233;serv&#233;s au personnel autoris&#233; et limit&#233;s &#224; ce qui est utile.</p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">5. Finalit&#233;s</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">Ces donn&#233;es servent uniquement &#224; :</p>
        <ul style="font-size:14px; line-height:1.7; margin:0 0 10px; padding-left:22px;">
            <li>inscrire les &#233;l&#232;ves et g&#233;rer leur scolarit&#233; ;</li>
            <li>saisir les notes, &#233;tablir les bulletins et suivre les absences ;</li>
            <li>g&#233;rer les paiements et d&#233;livrer les re&#231;us ;</li>
            <li>organiser les examens et les compositions ;</li>
            <li>g&#233;rer les comptes du personnel et assurer la s&#233;curit&#233; du logiciel.</li>
        </ul>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">Elles ne sont ni vendues ni utilis&#233;es &#224; des fins publicitaires.</p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">6. Fondement et consentement</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">Les donn&#233;es sont trait&#233;es pour l'inscription et le suivi scolaire des &#233;l&#232;ves. Les &#233;l&#232;ves &#233;tant mineurs, l'&#233;cole traite leurs donn&#233;es avec l'autorisation de leurs parents ou tuteurs, conform&#233;ment au Code du num&#233;rique. Cette autorisation peut &#234;tre retir&#233;e &#224; tout moment aupr&#232;s de la direction.</p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">7. Qui acc&#232;de aux donn&#233;es</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">L'acc&#232;s est limit&#233; au personnel autoris&#233;, selon son r&#244;le : administrateur, directeur, comptable, secr&#233;taire, enseignant. Un enseignant ne voit que sa classe. Les donn&#233;es ne sont communiqu&#233;es &#224; des tiers que si la loi l'exige ou avec l'accord des parents.</p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">8. H&#233;bergement et transferts</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">Le logiciel est h&#233;berg&#233; par : <span style="background:#fff3b0; padding:1px 6px; border-radius:4px;">&#192; compl&#233;ter : h&#233;bergeur et pays d'h&#233;bergement</span></p>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">Aucune donn&#233;e n'est transf&#233;r&#233;e hors du B&#233;nin sans l'autorisation pr&#233;alable de l'APDP, comme le pr&#233;voit le Code du num&#233;rique.</p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">9. Dur&#233;e de conservation</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">Les donn&#233;es ne sont pas conserv&#233;es plus longtemps que n&#233;cessaire &#224; leur finalit&#233;.</p>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;"><span style="background:#fff3b0; padding:1px 6px; border-radius:4px;">&#192; compl&#233;ter : dur&#233;es retenues par la direction, par exemple dossier d'un &#233;l&#232;ve apr&#232;s son d&#233;part, donn&#233;es financi&#232;res, comptes du personnel</span></p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">10. S&#233;curit&#233;</h2>
        <ul style="font-size:14px; line-height:1.7; margin:0 0 10px; padding-left:22px;">
            <li>comptes personnels, mots de passe jamais conserv&#233;s en clair et expiration de la session apr&#232;s une p&#233;riode d'inactivit&#233; ;</li>
            <li>droits d'acc&#232;s d&#233;finis par r&#244;le ;</li>
            <li>fichiers des &#233;preuves priv&#233;s, verrouill&#233;s jusqu'&#224; leur date d'ouverture ;</li>
            <li>journal des consultations et des actions sensibles ;</li>
            <li>sauvegardes : <span style="background:#fff3b0; padding:1px 6px; border-radius:4px;">&#192; compl&#233;ter : fr&#233;quence et lieu des sauvegardes</span></li>
        </ul>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">11. Violation de donn&#233;es</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">En cas de perte, de fuite ou d'acc&#232;s non autoris&#233; &#224; des donn&#233;es, l'&#233;cole pr&#233;vient sans d&#233;lai l'APDP et les personnes concern&#233;es, comme l'exige le Code du num&#233;rique.</p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">12. Vos droits</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">Tout parent, tuteur, &#233;l&#232;ve ou membre du personnel peut demander &#224; la direction :</p>
        <ul style="font-size:14px; line-height:1.7; margin:0 0 10px; padding-left:22px;">
            <li><strong>l'acc&#232;s</strong> aux donn&#233;es qui le concernent (r&#233;ponse sous 60 jours) ;</li>
            <li><strong>la correction</strong> ou <strong>la suppression</strong> de donn&#233;es inexactes ou inutiles (r&#233;ponse sous 45 jours) ;</li>
            <li><strong>l'opposition</strong> &#224; un traitement (r&#233;ponse sous 30 jours) ;</li>
            <li>le retrait de son autorisation.</li>
        </ul>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">La demande se fait par &#233;crit &#224; la direction, par e-mail &#224; {{ $ecole['email'] }} ou directement &#224; l'&#233;cole. En cas de difficult&#233;, vous pouvez saisir l'APDP (www.apdp.bj).</p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">13. Cookies</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">Le logiciel utilise uniquement des cookies techniques n&#233;cessaires &#224; la connexion et &#224; la s&#233;curit&#233; de la session.</p>

        <h2 style="font-size:14px; color:#1a73e8; margin:26px 0 10px; border-bottom:1px solid #e0e0e0; padding-bottom:6px;">14. Modifications</h2>
        <p style="font-size:14px; line-height:1.7; margin:0 0 10px;">Cette politique peut &#234;tre mise &#224; jour. La version en vigueur est toujours celle de cette page. Version 1.0, derni&#232;re mise &#224; jour : 07/12/2026.</p>

        <div style="margin-top:28px;">
            <a href="{{ $retour }}" style="color:#1a73e8; text-decoration:none; font-size:14px;">&#8592; Retour</a>
            <span style="color:#ccc; margin:0 8px;">|</span>
            <a href="/mentions-legales" style="color:#1a73e8; text-decoration:none; font-size:14px;">Mentions l&#233;gales</a>
            <span style="color:#ccc; margin:0 8px;">|</span>
            <a href="/conditions" style="color:#1a73e8; text-decoration:none; font-size:14px;">R&#232;glement d'utilisation</a>
        </div>

    </div>

</div>

</body>
</html>
