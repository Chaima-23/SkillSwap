@props(['offer'])
<article class="offer card-x reveal" style="--c:{{ $offer->color }}">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <span class="chip">{{ $offer->category_name }}</span><span class="chip" style="--c:var(--mute)"><i class="bi bi-clock"></i> {{ $offer->duration }} h</span>
  </div>
  <h3>{{ $offer->title }}</h3>
  <p class="text-secondary flex-grow-1">{{ \Illuminate\Support\Str::limit($offer->description, 110) }}</p>
  <div class="meta mb-3"><span><i class="bi bi-bar-chart"></i> {{ $offer->level }}</span></div>
  <div class="d-flex align-items-center gap-2 mb-3"><span class="av" style="--c:{{ $offer->user->color }}">{{ $offer->user->initials }}</span>
    <div class="lh-sm"><strong>{{ $offer->user->name }}</strong><div class="small"><x-rating-stars :rating="(float) $offer->reviews_avg_rating" :count="$offer->reviews_count"/></div></div></div>
  <a href="{{ route('offers.show', $offer) }}" class="btn-o justify-content-center">Voir l'offre <i class="bi bi-arrow-right"></i></a>
</article>
