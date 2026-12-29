{{-- PDF + audio upload fields, shown according to the selected format. $book is null on "create". --}}
@php $book = $book ?? null; $fmt = old('format', $book->format ?? 'hard'); @endphp

<div class="mb-3 {{ $fmt !== 'pdf' ? 'd-none' : '' }}" id="pdfField">
    <label class="form-label" for="pdf">PDF source file</label>
    <input type="file" id="pdf" name="pdf" class="form-control {{ $errors->has('pdf') ? 'is-invalid' : '' }}" accept="application/pdf,.pdf">
    @error('pdf')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-text small dim">
        @if ($book && $book->pdf_name)
            Current file: <strong>{{ $book->pdf_name }}</strong> ({{ \App\Models\Book::humanSize($book->pdf_size) }}) ·
            <a href="{{ route('admin.books.file', [$book, 'pdf']) }}">download</a>. Leave empty to keep it.
        @else
            Required for PDF editions · PDF only, up to 20&nbsp;MB · stored privately and served only to buyers.
        @endif
    </div>
</div>

<div class="mb-3 {{ $fmt !== 'cd' ? 'd-none' : '' }}" id="audioField">
    <label class="form-label" for="audio">Audio file <span class="req">*</span></label>
    <input type="file" id="audio" name="audio" class="form-control {{ $errors->has('audio') ? 'is-invalid' : '' }}" accept="audio/*,.mp3,.wav,.ogg,.m4a,.aac,.flac">
    @error('audio')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-text small dim">
        Required for audio editions · MP3, WAV, OGG, M4A, AAC or FLAC, up to 50&nbsp;MB · sold digitally, stored privately and streamed only to buyers.
    </div>
    @if ($book && $book->audio_path)
        <div class="mt-2 small">
            Current file: <strong>{{ $book->audio_name }}</strong> ({{ \App\Models\Book::humanSize($book->audio_size) }}) ·
            <a href="{{ route('admin.books.file', [$book, 'audio']) }}">download</a>
            @if ($book->hasAudio())
                <audio class="d-block mt-2 w-100" controls preload="none" src="{{ route('books.audio', $book) }}"></audio>
            @else
                <div class="form-err mt-2">The stored file is missing from the server — please upload it again.</div>
            @endif
        </div>
    @endif
</div>

<script>
    (function () {
        var radios = document.querySelectorAll('input[name="format"]');
        var pdf = document.getElementById('pdfField');
        var audio = document.getElementById('audioField');
        function sync() {
            var v = (document.querySelector('input[name="format"]:checked') || {}).value;
            pdf.classList.toggle('d-none', v !== 'pdf');
            audio.classList.toggle('d-none', v !== 'cd');
        }
        radios.forEach(function (r) { r.addEventListener('change', sync); });
        sync();
    })();
</script>
