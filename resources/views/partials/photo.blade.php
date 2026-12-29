{{-- Image slot.
     Params: name (required), src (optional remote URL), ratio, alt, class,
             href (optional: makes the whole image a link), red (optional: red border)
     Looks for a local file public/images/{name}.(jpg|jpeg|png|webp|svg); an explicit remote
     $src is preferred (higher resolution) and the local file is used as a fallback. --}}
@php
    $local = null;
    foreach (['jpg', 'jpeg', 'png', 'webp', 'svg'] as $ext) {
        if (file_exists(public_path('images/'.$name.'.'.$ext))) { $local = asset('images/'.$name.'.'.$ext); break; }
    }
    $main = $src ?? $local;

    // Sharper photos: for Unsplash URLs build a responsive srcset (800 / 1200 / 2000 px wide, quality 90)
    $srcset = null;
    if ($main && str_contains($main, 'images.unsplash.com')) {
        $base = preg_replace(['/([?&])w=\d+/', '/([?&])q=\d+/'], '$1', $main);
        $base = rtrim(preg_replace('/&{2,}/', '&', $base), '&?');
        $sep = str_contains($base, '?') ? '&' : '?';
        $srcset = collect([800, 1200, 2000])->map(fn ($w) => $base.$sep.'q=90&w='.$w.' '.$w.'w')->implode(', ');
        $main = $base.$sep.'q=90&w=1600';
    }
    $tag = ($href ?? null) ? 'a' : 'div';
@endphp
@if ($href ?? null)<a href="{{ $href }}" class="photo-link" aria-label="{{ $alt ?? 'Open the catalogue' }}">@endif
<div class="photo {{ ($red ?? false) ? 'photo-red' : '' }} {{ $class ?? '' }}" style="aspect-ratio: {{ $ratio ?? '4 / 3' }}">
    @if ($main)
        <img src="{{ $main }}"
             @if ($srcset) srcset="{{ $srcset }}" sizes="(max-width: 767px) 100vw, 33vw" @endif
             alt="{{ $alt ?? 'Bookshelves' }}"
             width="1600" height="1200"
             loading="lazy" decoding="async"
             @if ($local && $main !== $local) onerror="this.onerror=null;this.removeAttribute('srcset');this.src='{{ $local }}';" @endif>
    @else
        <div class="photo-ph">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
            <span>Image placeholder</span>
            <small>public/images/{{ $name }}.jpg</small>
        </div>
    @endif
</div>
@if ($href ?? null)</a>@endif
