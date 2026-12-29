@php $messages = session('toast') ? (array) session('toast') : []; @endphp
@if ($messages)
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toasts">
        @foreach ($messages as $msg)
            <div class="toast-mg">
                <span class="t-ic">@include('partials.icon', ['name' => 'check'])</span>
                <span>{{ $msg }}</span>
            </div>
        @endforeach
    </div>
@endif