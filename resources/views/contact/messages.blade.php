@extends('layouts.admin')
@section('title', 'Admin · Contact Messages')

@section('content')
@php $unread = $messages->where('is_read', false)->count(); @endphp
<header class="masthead">
    <div><h1>Messages</h1></div>
</header>

@forelse ($messages as $m)
    <article class="order {{ $m->is_read ? '' : 'unread' }}">
        <header class="d-flex justify-content-between align-items-baseline flex-wrap gap-2">
            <div>
                <strong>{{ $m->name }}</strong>
                <span class="kicker ms-2">{{ $m->created_at->format('j M Y · H:i') }}</span>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="bdg {{ $m->is_read ? 'bdg-paid' : 'bdg-pending' }}">{{ $m->is_read ? 'Resolved' : 'New' }}</span>
                @unless ($m->is_read)
                    <form method="POST" action="{{ route('admin.messages.read', $m) }}">
                        @csrf
                        <button class="btn btn-line" type="submit">@include('partials.icon', ['name' => 'check']) Mark resolved</button>
                    </form>
                @endunless
            </div>
        </header>
        <div class="o-items">
            <div class="o-line"><span class="dim">Email</span><a href="mailto:{{ $m->email }}">{{ $m->email }}</a></div>
            <div class="o-line"><span class="dim">Phone</span><span class="mono">{{ $m->phone ?: '—' }}</span></div>
        </div>
        <p class="mt-2 mb-0" style="white-space: pre-line">{{ $m->message }}</p>
    </article>
@empty
    <div class="empty mt-4">
        @include('partials.icon', ['name' => 'mail'])
        <p>No messages yet. Notes sent through the contact form will appear here.</p>
    </div>
@endforelse
@endsection
