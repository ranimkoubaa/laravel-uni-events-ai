@php
    $variant = $variant ?? 'color';
    $size = $size ?? 'md';
    $logoFile = $variant === 'white' ? 'assets/img/logo-iit-white.png' : 'assets/img/logo-iit.png';
    $classes = trim('iit-official-logo iit-official-logo--' . $variant . ' iit-official-logo--' . $size . ' ' . ($class ?? ''));
@endphp

<span class="{{ $classes }}" role="img" aria-label="Institut International de Technologie de Sfax">
    <img src="{{ asset($logoFile) }}" alt="Institut International de Technologie de Sfax">
</span>
