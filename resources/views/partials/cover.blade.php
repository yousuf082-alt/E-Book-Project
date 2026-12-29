@php
    $palette = ['#9c3b22', '#33513d', '#8a6b2a', '#2f3d4c', '#5a3a4d', '#26302a'];
    $motifs = ['m-frame', 'm-rules', 'm-diamond'];
    $seed = abs(crc32($book->title));
    $color = $book->cover_color ?: $palette[$seed % count($palette)];
    $motif = $motifs[$seed % count($motifs)];
    $size = $size ?? '';
@endphp
@if ($book->cover_image_path)
<div class="cover cover-img {{ $size }}" style="--cv: {{ $color }}">
    <img src="{{ $book->cover_url }}" alt="Cover of {{ $book->title }}" loading="lazy">
</div>
@else
<div class="cover {{ $size }} {{ $motif }}" style="--cv: {{ $color }}">
    <span class="cv-mark"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1"><rect x="3.4" y="3.4" width="5.2" height="5.2" transform="rotate(45 6 6)"/></svg></span>
    <span class="cv-title">{{ $book->title }}</span>
    <span class="cv-author">{{ $book->author }}</span>
</div>
@endif
