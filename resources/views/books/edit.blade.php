@extends('layouts.admin')
@section('title', 'Admin · Edit Title')

@section('content')
<header class="masthead">
    <div><h1>Edit “{{ $book->title }}”</h1></div>
</header>

@if ($errors->any())
    <div class="form-err mt-3">{{ $errors->first() }}</div>
@endif

<div class="admin-grid mt-4">
<form class="panel" id="bookForm" method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
        <div class="mb-3">
            <label class="form-label" for="title">Title</label>
            <input class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}" id="title" name="title" value="{{ old('title', $book->title) }}" placeholder="Book title">
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="author">Publisher</label>
            <input class="form-control {{ $errors->has('author') ? 'is-invalid' : '' }}" id="author" name="author" value="{{ old('author', $book->author) }}" placeholder="Author name">
            @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3 mb-3">
            <div class="col-6">
                <label class="form-label" for="price">Price (USD)</label>
                <input class="form-control mono {{ $errors->has('price') ? 'is-invalid' : '' }}" id="price" name="price" type="number" min="0.5" step="0.5" value="{{ old('price', $book->price) }}" placeholder="24.00">
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-6">
                <label class="form-label" for="year">Year</label>
                <input class="form-control mono" id="year" name="year" type="number" min="1900" max="2030" value="{{ old('year', $book->year) }}" placeholder="2024">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="category_id">Shelf</label>
            <select class="form-select" id="category_id" name="category_id">
                <option value="">— none yet —</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $book->category_id) == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <div class="form-label">Format</div>
            <div class="d-flex gap-2 flex-wrap">
                @foreach (['hard' => 'Hard copy', 'pdf' => 'PDF edition', 'cd' => 'Audio edition'] as $value => $label)
                    <label class="fmt-opt">
                        <input type="radio" name="format" value="{{ $value }}" {{ old('format', $book->format) === $value ? 'checked' : '' }}>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-6">
                <label class="form-label" for="stock">Stock <span class="dim">(hard copies only)</span></label>
                <input class="form-control mono" id="stock" name="stock" type="number" min="0" value="{{ old('stock', $book->stock ?? 0) }}">
            </div>
            <div class="col-6 d-flex flex-column justify-content-end">
                <div class="form-label">Cover cloth</div>
                <div class="swatch-row">
                    <label class="m-0">
                        <input type="radio" class="swatch-input" name="cover_color" value="" {{ ! old('cover_color', $book->cover_color) ? 'checked' : '' }}>
                        <span class="swatch auto" title="Publisher&rsquo;s auto pattern">A</span>
                    </label>
                    @foreach ($palette as $c)
                        <label class="m-0">
                            <input type="radio" class="swatch-input" name="cover_color" value="{{ $c }}" {{ old('cover_color', $book->cover_color) === $c ? 'checked' : '' }}>
                            <span class="swatch" style="background: {{ $c }}" title="Cloth {{ $c }}"></span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="description">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" placeholder="A short description shown in the catalogue.">{{ old('description', $book->description) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label" for="cover_image">Cover image <span class="dim">(optional)</span></label>
            <input type="file" id="cover_image" name="cover_image" class="form-control {{ $errors->has('cover_image') ? 'is-invalid' : '' }}" accept="image/png,image/jpeg,image/webp">
            @error('cover_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if ($book->cover_image_path)<div class="mt-2"><img src="{{ $book->cover_url }}" alt="Current cover" style="height:90px;border:1px solid var(--ink)"></div>@endif
            <div class="form-text small dim">Leave empty to keep the current cover.</div>
        </div>
        @include('books.partials.file-fields', ['book' => $book])
        <button class="btn btn-brick" type="submit">@include('partials.icon', ['name' => 'check']) Save changes</button>
    </form>

    <div class="panel">
        <div class="kicker mb-1">As it will appear</div>
        <div class="panel-title">Live preview</div>
        <div id="bkPreview"></div>
    </div>
</div>
@endsection