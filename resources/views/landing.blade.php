@extends('layouts.app')

@section('title', 'Landing Page')
@section('page-title', 'Pagina Landing')

@section('header-buttons')
    <a href="{{ route('admin.referrers') }}" class="btn">Admin Referrers</a>
@endsection

@php
    use Illuminate\Support\Str;
    $tz = config('app.timezone', 'Europe/Chisinau');
@endphp

@section('content')
    <div class="card {{ $entry ? 'card-success' : 'card-info' }}">
        <p>{{ $message }}</p>
    </div>

    @if($entry)
        <div class="card">
            <h2>Detalii înregistrare:</h2>
            <p><strong>ID înregistrare:</strong> <span class="badge badge-primary">#{{ $entry->id }}</span></p>

            <p>
                <strong>URL referrer:</strong>
                @if($entry->referrer_url)
                    <a href="{{ $entry->referrer_url }}" target="_blank" rel="noopener">
                        {{ $entry->referrer_url }}
                    </a>
                @else
                    —
                @endif
            </p>

            <p><strong>Host:</strong> {{ $entry->referrer_host ?? '—' }}</p>

            {{-- Dacă ai câmpurile noi, afișează-le (nu strică nici dacă lipsesc) --}}
            <p><strong>Source:</strong> {{ $entry->source ?? '—' }}
                @if(!empty($entry->sd_source))
                    <span class="badge">{{ $entry->sd_source }}</span>
                @endif
                @if(!empty($entry->utm_source))
                    <span class="badge">utm: {{ $entry->utm_source }}</span>
                @endif
            </p>
            <p><strong>CLID:</strong> {{ $entry->clid ?? '—' }}</p>

            <p><strong>IP:</strong> {{ $entry->ip ?? '—' }}</p>
            <p><strong>User-Agent:</strong> {{ Str::limit($entry->user_agent ?? '', 180) ?: '—' }}</p>
            <p class="text-muted">
                Creat la: {{ optional($entry->created_at)->timezone($tz)?->format('d.m.Y H:i:s') ?? '—' }}
            </p>
        </div>
    @endif

    <div class="card">
        <h2>Testează funcționalitatea:</h2>
        <p>Pentru a testa, accesează una dintre paginile de mai jos și apoi revino aici folosind link-ul:</p>

        <div class="mt-3">
            <a href="{{ route('test.page1') }}" class="btn btn-secondary">Pagina de test 1</a>
            <a href="{{ route('test.page2') }}" class="btn btn-secondary">Pagina de test 2</a>
        </div>

        <div class="mt-3">
            <p class="text-muted">Sau folosește comenzi curl pentru testare:</p>
            <pre style="background:#f5f5f5;padding:1rem;border-radius:4px;overflow:auto">
# Test cu referrer extern (se va înregistra)
curl -H "Referer: https://facebook.com" "{{ url('/landing') }}"

# Test cu referrer intern (nu se va înregistra)
curl -H "Referer: {{ url('/test-page-1') }}" "{{ url('/landing') }}"

# Test fără referrer (nu se va înregistra, dacă păstrezi regula actuală)
curl "{{ url('/landing') }}"

# (opțional) Test fără Referer, dar cu sursă explicită în query (se va înregistra dacă ai logica sd/utm în service)
curl "{{ url('/landing?sd_source=instagram&utm_campaign=test') }}"
</pre>
        </div>
    </div>
@endsection
