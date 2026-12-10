@props(['status'])
@php
    // statut en base (anglais) => [classe CSS du template, libellé affiché]
    $map = [
        'pending'   => ['en_attente', 'En attente'],
        'accepted'  => ['acceptee', 'Acceptée'],
        'refused'   => ['refusee', 'Refusée'],
        'completed' => ['terminee', 'Terminée'],
        'cancelled' => ['annulee', 'Annulée'],
        'handled'   => ['terminee', 'Traité'],
        'ignored'   => ['annulee', 'Ignoré'],
        'active'    => ['terminee', 'Actif'],
        'suspended' => ['annulee', 'Suspendu'],
        'visible'   => ['terminee', 'Visible'],
        'hidden'    => ['en_attente', 'Masquée'],
    ];
    [$class, $label] = $map[$status] ?? ['annulee', $status];
@endphp
<span class="badge-st st-{{ $class }}">{{ $label }}</span>
