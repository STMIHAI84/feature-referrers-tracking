@extends('layouts.app')

@section('title', 'Admin Referrers')
@section('page-title', 'Referrers recenți')

@section('header-buttons')
    <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a href="{{ route('landing') }}" class="btn">Landing page</a>
        <a href="{{ route('test.page1') }}" class="btn btn-secondary">Test 1</a>
        <a href="{{ route('test.page2') }}" class="btn btn-secondary">Test 2</a>
    </div>
@endsection

@section('content')
    <style>
        .table-container{overflow:auto}
        .url-cell,.user-agent-cell{max-width:380px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .badge-src{padding:.2rem .45rem;border-radius:.5rem;font-size:.75rem;color:#fff;display:inline-block}
        .src-direct{background:#6b7280}.src-facebook{background:#1877f2}.src-instagram{background:#d6249f}
        .src-telegram{background:#24a1de}.src-whatsapp{background:#25d366}.src-twitter{background:#1d9bf0}
        .src-linkedin{background:#0a66c2}.src-google{background:#4285f4}.src-other{background:#9ca3af}
        .copy-btn{margin-left:.5rem;font-size:.75rem;padding:.1rem .4rem;border:1px solid #ddd;border-radius:.35rem;background:#f9fafb;cursor:pointer}
        .nowrap{white-space:nowrap}
    </style>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-number">{{ number_format($stats['count']) }}</div>
            <div class="stat-label">Total referrers</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ number_format($stats['unique_hosts']) }}</div>
            <div class="stat-label">Domenii unice</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ number_format($stats['unique_ips']) }}</div>
            <div class="stat-label">IP-uri unice</div>
        </div>
    </div>

    @if($items->count() > 0)
        <div class="table-container">
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Creat la</th>
                    <th>Sursă</th>
                    <th>sd_source</th>
                    <th>utm_source</th>
                    <th>CLID</th>
                    <th>Host</th>
                    <th>URL complet</th>
                    <th>Landing</th>
                    <th>IP</th>
                    <th>User-Agent</th>
                </tr>
                </thead>
                <tbody>
                @foreach($items as $r)
                    @php
                        $tz = config('app.timezone', 'Europe/Chisinau');
                        $src = strtolower($r->source ?? 'direct');
                        $srcClass = 'src-'.(in_array($src, ['facebook','instagram','telegram','whatsapp','twitter','linkedin','google','direct']) ? $src : 'other');
                    @endphp
                    <tr>
                        <td><span class="badge badge-primary">#{{ $r->id }}</span></td>
                        <td class="timestamp nowrap">{{ optional($r->created_at)->timezone($tz)->format('d.m.Y H:i') }}</td>
                        <td class="nowrap">
                            <span class="badge-src {{ $srcClass }}">{{ $src }}</span>
                        </td>
                        <td class="nowrap">{{ $r->sd_source ?? '—' }}</td>
                        <td class="nowrap">{{ $r->utm_source ?? '—' }}</td>
                        <td class="nowrap">{{ $r->clid ?? '—' }}</td>
                        <td>{{ $r->referrer_host ?? '—' }}</td>
                        <td class="url-cell" title="{{ $r->referrer_url }}">
                            @if($r->referrer_url)
                                <a href="{{ $r->referrer_url }}" target="_blank" rel="noopener">{{ $r->referrer_url }}</a>
                                <button class="copy-btn" data-copy="{{ $r->referrer_url }}">Copy</button>
                            @else
                                —
                            @endif
                        </td>
                        <td class="nowrap">{{ $r->landing_path }}</td>
                        <td class="nowrap">{{ $r->ip }}</td>
                        <td class="user-agent-cell" title="{{ $r->user_agent }}">{{ $r->user_agent }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:12px">
            {{ $items->withQueryString()->links() }}
        </div>
    @else
        <div class="empty-state">
            <div>📊</div>
            <h3>Nu există referrers înregistrați</h3>
            <p>Încearcă să accesezi pagina landing din alte surse (social, email, webview).</p>
        </div>
    @endif

    <script>
        document.addEventListener('click', function(e){
            if(e.target && e.target.matches('.copy-btn')){
                const v = e.target.getAttribute('data-copy');
                navigator.clipboard.writeText(v || '').then(()=>{
                    e.target.textContent = 'Copied';
                    setTimeout(()=> e.target.textContent = 'Copy', 1200);
                });
            }
        });
    </script>
@endsection
