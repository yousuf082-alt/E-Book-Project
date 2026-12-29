@extends('layouts.admin')
@section('title', 'Admin · Inventory')

@section('content')
<header class="masthead">
    <div><div class="kicker">Admin</div><h1>Inventory</h1></div>
</header>

<div class="d-flex justify-content-between align-items-center border-bottom border-2 pb-2 mt-4 flex-wrap gap-2" style="border-color: var(--ink) !important;">
    <h2 class="panel-title mb-0">Current inventory</h2>
    <div class="d-flex gap-2 align-items-center">
        <span class="kicker">click the bin twice to remove</span>
        <a class="btn btn-brick" href="{{ route('admin.books.create') }}">@include('partials.icon', ['name' => 'plus']) Add a title</a>
    </div>
</div>

@php $tabs = ['' => 'All', 'hard' => 'Hard copies', 'pdf' => 'PDF books', 'cd' => 'Audio editions']; @endphp
<div class="chipset mt-3">
    @foreach ($tabs as $value => $label)
        <a class="chip {{ ($format ?? '') === (string) $value ? 'active' : '' }}" href="{{ route('admin.books.index', $value ? ['format' => $value] : []) }}">
            {{ $label }} <span class="dim">({{ $value ? ($counts[$value] ?? 0) : $counts->sum() }})</span>
        </a>
    @endforeach
</div>

<div class="table-responsive mt-3">
    <table class="table table-mg align-middle">
        <thead>
            <tr><th>Title</th><th>Shelf</th><th>Format</th><th>Price</th><th>Stock</th><th>Uploaded file</th><th>Added</th><th></th></tr>
        </thead>
        <tbody>
            @foreach ($books as $book)
                @php
                    $palette = ['#9c3b22', '#33513d', '#8a6b2a', '#2f3d4c', '#5a3a4d', '#26302a'];
                    $color = $book->cover_color ?: $palette[abs(crc32($book->title)) % 6];
                    $fmtLabel = \App\Models\Book::FORMATS;
                @endphp
                <tr>
                    <td>
                        <span class="cloth-chip" style="--cv: {{ $color }}"></span>
                        <a href="{{ route('books.show', $book) }}" class="text-reset"><strong>{{ $book->title }}</strong></a>
                        <div class="small dim">{{ $book->author }}</div>
                    </td>
                    <td class="small">{{ $book->category?->name ?? '—' }}</td>
                    <td><span class="bdg bdg-{{ $book->format }}">{{ $fmtLabel[$book->format] }}</span></td>
                    <td class="mono">${{ $book->price }}</td>
                    <td class="mono">{{ $book->stock ?? '—' }}</td>
                    <td class="small">
                        @if ($book->format === 'pdf' && $book->pdf_name)
                            <a href="{{ route('admin.books.file', [$book, 'pdf']) }}" title="Download PDF">{{ $book->pdf_name }}</a>
                            <div class="dim">{{ \App\Models\Book::humanSize($book->pdf_size) }}</div>
                        @elseif ($book->format === 'cd' && $book->audio_name)
                            <a href="{{ route('admin.books.file', [$book, 'audio']) }}" title="Download audio">{{ $book->audio_name }}</a>
                            <div class="dim">{{ \App\Models\Book::humanSize($book->audio_size) }}</div>
                        @elseif ($book->format === 'pdf')
                            <span class="dim">no PDF yet</span>
                        @else
                            <span class="dim">—</span>
                        @endif
                    </td>
                    <td class="small dim">{{ $book->created_at->format('j M Y') }}</td>
                    <td class="text-end">
                      <div class="d-inline-flex gap-1 align-items-center">
                        <a class="icon-btn" href="{{ route('admin.books.edit', $book) }}" title="Edit title" aria-label="Edit {{ $book->title }}">
                            @include('partials.icon', ['name' => 'pencil'])
                        </a>
                        <form method="POST" action="{{ route('admin.books.destroy', $book) }}">
                            @csrf
                            @method('DELETE')
                            <button class="icon-btn" type="submit" data-arm title="Remove title" aria-label="Remove {{ $book->title }}">
                                @include('partials.icon', ['name' => 'trash'])
                            </button>
                        </form>
                      </div>
                    </td>
                </tr>
            @endforeach
            @if ($books->isEmpty())
                <tr><td colspan="8" class="dim text-center py-4">No titles in this format yet.</td></tr>
            @endif
        </tbody>
    </table>
</div>
@endsection