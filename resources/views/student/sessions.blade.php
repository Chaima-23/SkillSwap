@extends('layouts.student')
@section('page', 'Mes séances')
@section('content')
<div class="tabs-x mb-3" id="tabs"><button class="on" data-pane="give">Je donne</button><button data-pane="learn">J'apprends</button></div>
<div class="pane on" id="pane-give">
  @forelse($given as $booking)<x-session-card :booking="$booking" role="give"/>@empty<div class="empty card-x"><i class="bi bi-inbox"></i><p class="text-secondary mt-2 mb-0">Aucune demande reçue pour le moment. Publiez une offre pour en recevoir.</p></div>@endforelse
</div>
<div class="pane" id="pane-learn">
  @forelse($learned as $booking)<x-session-card :booking="$booking" role="learn"/>@empty<div class="empty card-x"><i class="bi bi-calendar-x"></i><p class="text-secondary mt-2 mb-0">Aucune séance. <a href="{{ route('offers.index') }}">Trouvez une offre</a>.</p></div>@endforelse
</div>
@endsection
