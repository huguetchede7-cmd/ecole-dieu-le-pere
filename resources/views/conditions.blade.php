<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Conditions d'utilisation</title>
</head>
<body style="margin:0; background:#f4f6f9; font-family:Arial, sans-serif; color:#333;">

<div style="max-width:760px; margin:30px auto; padding:0 16px;">

    <div style="background:white; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08); padding:32px;">

        <h1 style="font-size:22px; color:#1a73e8; margin:0 0 4px;">Conditions d'utilisation</h1>
        <p style="font-size:14px; color:#888; margin:0 0 24px;">École Dieu le Père</p>

        <ol style="font-size:14px; line-height:1.7; padding-left:20px; margin:0 0 24px;">
            <li><strong>Objet.</strong> Ce logiciel sert à la gestion de l'école. Il est réservé au personnel autorisé.</li>
            <li><strong>Compte personnel.</strong> Chaque utilisateur a son propre compte. Il ne partage pas son mot de passe et se déconnecte après usage.</li>
            <li><strong>Respect du rôle.</strong> Chacun utilise uniquement les fonctions liées à son rôle (enseignant, comptable, secrétaire, directeur, administrateur).</li>
            <li><strong>Confidentialité des données.</strong> Les informations sur les élèves, les notes, les paiements et les épreuves sont confidentielles. Elles servent uniquement aux besoins de l'école. Il est interdit de les divulguer, de les copier ou de les photographier hors de ce cadre.</li>
            <li><strong>Épreuves.</strong> Les épreuves restent confidentielles jusqu'à leur date d'ouverture. Chaque consultation est enregistrée dans un journal.</li>
            <li><strong>Traçabilité.</strong> Certaines actions (corrections de notes, paiements, consultations d'épreuves) sont enregistrées avec leur auteur et leur date.</li>
            <li><strong>Exactitude.</strong> Chaque utilisateur saisit des informations exactes. Les notes sont corrigées uniquement selon la procédure prévue dans l'appli.</li>
            <li><strong>Manquements.</strong> Un non-respect de ces conditions peut entraîner la suspension du compte et d'autres sanctions décidées par la direction.</li>
            <li><strong>Modifications.</strong> L'école peut modifier ces conditions. Les utilisateurs en seront informés.</li>
        </ol>

        @if($dejaAccepte)
            <p style="font-size:14px; color:#2e7d32; background:#e6f4ea; padding:12px 16px; border-radius:8px; margin:0 0 16px;">
                ✅ Vous avez déjà accepté ces conditions.
            </p>
            <a href="/admin/dashboard" style="color:#1a73e8; text-decoration:none; font-size:14px;">← Retour au tableau de bord</a>
        @else
            @if($errors->any())
            <div style="background:#fdecea; color:#c62828; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:14px;">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="/conditions">
                @csrf

                <label style="display:flex; gap:10px; align-items:flex-start; font-size:14px; margin-bottom:20px; cursor:pointer;">
                    <input type="checkbox" name="accepte" value="1" style="margin-top:3px;">
                    <span>J'ai lu et j'accepte les conditions d'utilisation.</span>
                </label>

                <div style="display:flex; gap:16px; align-items:center;">
                    <button type="submit" style="padding:12px 28px; border:none; background:#1a73e8; color:white; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer;">
                        Continuer
                    </button>
                    <a href="/logout" style="color:#888; text-decoration:none; font-size:14px;">Me déconnecter</a>
                </div>
            </form>
        @endif

    </div>

</div>

</body>
</html>