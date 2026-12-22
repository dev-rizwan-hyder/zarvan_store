{{--
    Image box with a neutral fallback.
    @param string|null $path   storage-relative path
    @param string      $alt
    @param string      $class  extra classes for the box
    @param string      $icon   fallback icon
--}}
@php
    $class = $class ?? '';
    $icon = $icon ?? 'bi-image';
@endphp
<span class="media {{ $class }}">
    @if(! empty($path))
        <img src="{{ \App\Support\Media::url($path) }}" alt="{{ $alt ?? '' }}" loading="lazy" onerror="this.remove()">
    @endif
    <span class="media-fallback" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
    {!! $overlay ?? '' !!}
</span>
