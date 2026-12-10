@props(['size' => 36, 'text' => true])
<span class="logo d-inline-flex align-items-center gap-2">
  <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 48 48" role="img" aria-label="SkillSwap">
    <defs><linearGradient id="ssg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#5B3DF5"/><stop offset="1" stop-color="#12C2B0"/></linearGradient></defs>
    <rect width="48" height="48" rx="14" fill="url(#ssg)"/>
    <path d="M12 18h22M29 12.5l5.5 5.5-5.5 5.5" fill="none" stroke="#fff" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M36 31H14M19 25.5L13.5 31l5.5 5.5" fill="none" stroke="#FFC59B" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>
  @if($text)<span class="wm">Skill<b>Swap</b></span>@endif
</span>
