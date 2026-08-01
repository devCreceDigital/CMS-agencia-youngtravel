@props(['name' => '', 'fallback' => 'star'])

@php
    $name = trim((string) ($name ?? $slot ?? ''));
    $fallback = $fallback ?? 'star';
    $effective = $name !== '' ? $name : $fallback;
    $isFa = str_starts_with($effective, 'fa-') || str_starts_with($effective, 'fa ') || str_starts_with($effective, 'fas ') || str_starts_with($effective, 'far ') || str_starts_with($effective, 'fab ');
    $faClass = $isFa ? (str_starts_with($effective, 'fa-') ? 'fas ' . $effective : $effective) : '';
@endphp

@if ($isFa)
    <i {{ $attributes->merge(['class' => $faClass]) }}></i>
@else
    <span {{ $attributes->merge(['class' => 'material-symbols-outlined']) }}>{{ $effective }}</span>
@endif
