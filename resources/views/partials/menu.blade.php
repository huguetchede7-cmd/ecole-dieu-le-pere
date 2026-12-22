@php
    $role = session('utilisateur_role');
    $peut = fn(...$roles) => in_array($role, $roles, true);
@endphp

<div class="menu-label">Principal</div>

@if($peut('admin', 'directeur', 'comptable', 'secretaire', 'enseignant'))
<a href="/admin/dashboard" class="menu-item {{ request()->is('admin/dashboard') ? 'active' : '' }}"><span>📊</span> Tableau de bord</a>
@php
    $nbNonLus = \App\Models\Message::where('destinataire_id', session('utilisateur_id'))->whereNull('lu_le')->count();
@endphp
<a href="/admin/messages" class="menu-item {{ request()->is('admin/messages*') ? 'active' : '' }}"><span>✉️</span> Messages
    @if($nbNonLus > 0)
        <span style="background:#ea4335; color:white; border-radius:10px; padding:2px 8px; font-size:11px; font-weight:700; margin-left:6px;">{{ $nbNonLus }}</span>
    @endif
</a>
@endif

@if($peut('admin', 'directeur', 'secretaire'))
<a href="/admin/inscriptions" class="menu-item {{ request()->is('admin/inscriptions*') ? 'active' : '' }}"><span>📝</span> Inscription</a>

<a href="/admin/eleves" class="menu-item {{ request()->is('admin/eleves*') ? 'active' : '' }}"><span>🎒</span> Élèves</a>
@endif


@if($peut('admin', 'directeur'))
<details class="menu-groupe" {{ request()->is('admin/classes*', 'admin/matieres*', 'admin/utilisateurs*') ? 'open' : '' }}>
<summary>🏛️ Administrative</summary>

<a href="/admin/classes" class="menu-item {{ request()->is('admin/classes*') ? 'active' : '' }}"><span>🏫</span> Classes</a>

<a href="/admin/matieres" class="menu-item {{ request()->is('admin/matieres*') ? 'active' : '' }}"><span>📚</span> Matières</a>
@if($peut('admin'))
<a href="/admin/utilisateurs" class="menu-item {{ request()->is('admin/utilisateurs*') ? 'active' : '' }}"><span>👥</span> Enseignants</a>
@endif
</details>
@endif


@if($peut('admin', 'directeur', 'comptable'))
<details class="menu-groupe" {{ request()->is('admin/types-frais*', 'admin/paiements*', 'admin/recus*', 'admin/echeances*', 'admin/suivi-paiements*', 'admin/livret-caisse*') ? 'open' : '' }}>
<summary>💰 Finances</summary>

<a href="/admin/types-frais" class="menu-item {{ request()->is('admin/types-frais*') ? 'active' : '' }}"><span>💵</span> Types de frais</a>

@if($peut('admin', 'comptable'))
<a href="/admin/paiements" class="menu-item {{ request()->is('admin/paiements*') ? 'active' : '' }}"><span>💰</span> Paiements</a>
@endif

<a href="/admin/recus" class="menu-item {{ request()->is('admin/recus*') ? 'active' : '' }}"><span>🧾</span> Reçus</a>

<a href="/admin/echeances" class="menu-item {{ request()->is('admin/echeances*') ? 'active' : '' }}"><span>📆</span> Échéances</a>

@if($peut('admin', 'comptable'))
<a href="/admin/suivi-paiements" class="menu-item {{ request()->is('admin/suivi-paiements*') ? 'active' : '' }}"><span>✅</span> Suivi des paiements</a>
@endif

<a href="/admin/livret-caisse" class="menu-item {{ request()->is('admin/livret-caisse*') ? 'active' : '' }}"><span>📒</span> Livret de caisse</a>
</details>
@endif

@if($peut('admin', 'directeur', 'secretaire', 'enseignant'))
<details class="menu-groupe" {{ request()->is('admin/absences*', 'admin/notes*', 'admin/examens*', 'admin/epreuves*', 'admin/suivi-epreuves*', 'admin/journal-epreuves*') ? 'open' : '' }}>
<summary>🎓 Scolarité</summary>

<a href="/admin/absences" class="menu-item {{ request()->is('admin/absences*') ? 'active' : '' }}"><span>📅</span> Absences</a>

@if($peut('admin', 'directeur', 'enseignant'))
<a href="/admin/notes" class="menu-item {{ request()->is('admin/notes*') ? 'active' : '' }}"><span>📝</span> Évaluations, résultats et bulletins</a>

<a href="/admin/notes/corrections" class="menu-item {{ request()->is('admin/notes/corrections*') ? 'active' : '' }}"><span>✏️</span> Corrections de notes</a>

@if($peut('admin', 'directeur'))
<a href="/admin/examens" class="menu-item {{ request()->is('admin/examens*') ? 'active' : '' }}"><span>🗓️</span> Examens et compositions</a>
@endif

@if($peut('enseignant'))
<a href="/admin/epreuves" class="menu-item {{ request()->is('admin/epreuves*') ? 'active' : '' }}"><span>📄</span> Mes épreuves</a>
@endif

@endif

@if($peut('admin', 'directeur', 'secretaire'))
<a href="/admin/suivi-epreuves" class="menu-item {{ request()->is('admin/suivi-epreuves*') ? 'active' : '' }}"><span>📥</span> Suivi des épreuves</a>
@endif

@if($peut('admin', 'directeur'))
<a href="/admin/journal-epreuves" class="menu-item {{ request()->is('admin/journal-epreuves*') ? 'active' : '' }}"><span>🕵️</span> Journal des épreuves</a>
@endif

</details>
@endif


@if($peut('admin', 'directeur', 'secretaire'))
<details class="menu-groupe" {{ request()->is('admin/plaintes*', 'admin/parametres*') ? 'open' : '' }}>
<summary>🗂️ Secrétariat</summary>
<a href="/admin/plaintes" class="menu-item {{ request()->is('admin/plaintes*') ? 'active' : '' }}"><span>📋</span> Plaintes</a>
@if($peut('admin'))
<a href="/admin/parametres" class="menu-item {{ request()->is('admin/parametres*') ? 'active' : '' }}"><span>⚙️</span> Paramètres</a>
@endif
</details>
@endif

<a href="/conditions" class="menu-item {{ request()->is('conditions') ? 'active' : '' }}"><span>📜</span> Conditions d'utilisation</a>
<a href="/admin/mot-de-passe" class="menu-item {{ request()->is('admin/mot-de-passe') ? 'active' : '' }}"><span>&#128273;</span> Mon mot de passe</a>