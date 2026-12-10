<div id="toasts" aria-live="polite"></div>
@php
    $toast = session('success') ?? session('status');
    $type = 'ok';
    if (session('error')) { $toast = session('error'); $type = 'err'; }
    elseif ($errors->any()) { $toast = $errors->first(); $type = 'err'; }
@endphp
@if($toast)
<script>document.addEventListener('DOMContentLoaded',function(){toast(@json($toast), '{{ $type }}');});</script>
@endif
