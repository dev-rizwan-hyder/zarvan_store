@props(['status' => null, 'label' => null])
@php
    $key = strtolower((string) $status);
    $tone = match ($key) {
        'delivered', 'paid', 'active', 'completed', 'in stock' => 'success',
        'pending', 'unpaid', 'low stock'                       => 'warning',
        'processing', 'shipped'                                => 'info',
        'cancelled', 'refunded', 'failed', 'out of stock', 'expired' => 'danger',
        default                                                => 'neutral',
    };
@endphp
<span {{ $attributes->merge(['class' => 'pill pill-'.$tone]) }}>{{ $label ?? ucfirst(str_replace('_', ' ', $key)) }}</span>
