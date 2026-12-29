@extends('layouts.admin')
@section('title', 'Categories')

@section('content')
<header class="masthead">
    <div><h1>Categories</h1></div>
</header>

<p class="lede">Organise the catalogue into categories. Customers can filter books by category on the catalogue page.</p>

<div class="cat-grid">
    @foreach ($categories as $cat)
        <article class="cat-entry">
            <div class="d-flex justify-content-between align-items-baseline gap-2 flex-wrap">
                <h2 class="cat-name">{{ $cat->name }}</h2>
                <span class="kicker">{{ $cat->books_count }} title{{ $cat->books_count === 1 ? '' : 's' }}</span>
            </div>
            @if ($cat->description)<p class="cat-desc">{{ $cat->description }}</p>@endif
            <a class="btn btn-line" href="{{ route('catalogue', ['category' => $cat->slug]) }}">View books</a>
        </article>
    @endforeach
</div>

@can('admin')
    <form method="POST" action="{{ route('categories.store') }}" class="panel mt-4" novalidate>
        <div class="kicker mb-1">Admin</div><div class="panel-title">Add a category</div>
        @csrf
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label" for="catName">Name</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" id="catName" name="name" value="{{ old('name') }}" placeholder="e.g. Fiction">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-7">
                <label class="form-label" for="catDesc">Description</label>
                <input class="form-control" id="catDesc" name="description" value="{{ old('description') }}" placeholder="Short description (optional)">
            </div>
            <div class="col-12"><button class="btn btn-ink" type="submit">Add category</button></div>
        </div>
    </form>
@endcan
@endsection