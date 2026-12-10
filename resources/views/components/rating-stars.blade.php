@props(['rating' => 0, 'count' => null])
<span class="stars" title="{{ $rating }}/5">
  @for($i = 1; $i <= 5; $i++)<i class="bi {{ $rating >= $i ? 'bi-star-fill' : ($rating >= $i - .5 ? 'bi-star-half' : 'bi-star') }}"></i>@endfor
</span>
<strong class="ms-1">{{ number_format($rating, 1) }}</strong>@if($count)<span class="text-secondary small"> ({{ $count }} avis)</span>@endif
