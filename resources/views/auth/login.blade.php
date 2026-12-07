<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — École Dieu le Père</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 16px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }
        .logo { text-align: center; margin-bottom: 30px; }
        .logo h1 { color: #1a73e8; font-size: 22px; font-weight: 700; }
        .logo p { color: #666; font-size: 13px; margin-top: 4px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #333; margin-bottom: 6px; }
        input {
            width: 100%; padding: 12px 16px;
            border: 1px solid #ddd; border-radius: 8px;
            font-size: 14px; outline: none;
        }
        input:focus { border-color: #1a73e8; }
        .btn {
            width: 100%; padding: 13px;
            background: #1a73e8; color: white;
            border: none; border-radius: 8px;
            font-size: 15px; font-weight: 600; cursor: pointer;
        }
        .btn:hover { background: #0d47a1; }
        .error {
            background: #fdecea; color: #c62828;
            padding: 10px 14px; border-radius: 8px;
            font-size: 13px; margin-bottom: 20px;
        }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #999; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo">
            <h1>🏫 École Dieu le Père</h1>
            <p>Plateforme de gestion scolaire</p>
        </div>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="/login">
            @csrf
            <input type="hidden" name="cookies_ok" id="cookies_ok" value="">
            <div class="form-group">
                <label>Adresse email</label>
                <input type="email" name="email" placeholder="exemple@ecole.com" value="{{ old('email') }}" required/>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="mot_de_passe" placeholder="••••••••" required/>
            </div>
            <button type="submit" class="btn">Se connecter</button>
        </form>

        <div class="footer">
            © {{ date('Y') }} École Dieu le Père — Tous droits réservés
        </div>
                <div class="footer" style="margin-top:8px;">
            <a href="/mentions-legales" style="color:#888; text-decoration:none;">Mentions légales</a>
            &nbsp;·&nbsp;
            <a href="/politique-confidentialite" style="color:#888; text-decoration:none;">Politique de confidentialité</a>
        </div>
    </div>
    <div id="bandeau-cookies" style="display:none; position:fixed; left:0; right:0; bottom:0; background:white; box-shadow:0 -2px 12px rgba(0,0,0,0.15); padding:14px 20px; font-size:13px; color:#333; z-index:1000;">
    <div style="max-width:760px; margin:0 auto; display:flex; gap:16px; align-items:center; justify-content:space-between; flex-wrap:wrap;">
        <span>Ce site utilise uniquement des cookies techniques, indispensables &#224; la connexion et &#224; la s&#233;curit&#233; (aucun cookie publicitaire ni de suivi). Pour vous connecter, vous devez les accepter. <a href="/politique-confidentialite" style="color:#1a73e8;">En savoir plus</a></span>
        <span style="display:flex; gap:10px;">
            <button type="button" id="cookies-refuser" style="padding:8px 18px; border:1px solid #ccc; background:white; color:#555; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer;">Refuser</button>
            <button type="button" id="cookies-accepter" style="padding:8px 18px; border:none; background:#1a73e8; color:white; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer;">Accepter</button>
        </span>
    </div>
</div>

<div id="avis-refus" style="display:none; position:fixed; left:0; right:0; bottom:0; background:#fdecea; box-shadow:0 -2px 12px rgba(0,0,0,0.15); padding:14px 20px; font-size:13px; color:#c62828; z-index:1000;">
    <div style="max-width:760px; margin:0 auto; display:flex; gap:16px; align-items:center; justify-content:space-between; flex-wrap:wrap;">
        <span>Vous avez refus&#233; les cookies techniques. Ils sont indispensables au fonctionnement du logiciel : la connexion est donc d&#233;sactiv&#233;e.</span>
        <button type="button" id="cookies-revenir" style="padding:8px 18px; border:none; background:#c62828; color:white; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer;">Revenir sur mon choix</button>
    </div>
</div>

<script>
    (function () {
        var bandeau = document.getElementById('bandeau-cookies');
        var avis = document.getElementById('avis-refus');
        var champ = document.getElementById('cookies_ok');
        var bouton = document.querySelector('form button[type="submit"]');
        var choix = null;
        try { choix = localStorage.getItem('cookies_choix'); } catch (e) {}

        function appliquer() {
            if (choix === 'accepte') {
                bandeau.style.display = 'none';
                avis.style.display = 'none';
                champ.value = '1';
                bouton.disabled = false;
                bouton.style.opacity = '1';
            } else if (choix === 'refuse') {
                bandeau.style.display = 'none';
                avis.style.display = 'block';
                champ.value = '';
                bouton.disabled = true;
                bouton.style.opacity = '0.5';
            } else {
                bandeau.style.display = 'block';
                avis.style.display = 'none';
                champ.value = '';
                bouton.disabled = true;
                bouton.style.opacity = '0.5';
            }
        }

        function choisir(valeur) {
            choix = valeur;
            try { localStorage.setItem('cookies_choix', valeur); } catch (e) {}
            appliquer();
        }

        document.getElementById('cookies-accepter').addEventListener('click', function () { choisir('accepte'); });
        document.getElementById('cookies-refuser').addEventListener('click', function () { choisir('refuse'); });
        document.getElementById('cookies-revenir').addEventListener('click', function () { choisir('accepte'); });

        appliquer();
    })();
</script>
</body>
</html>