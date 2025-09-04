<?php

namespace App\Services;

use App\Models\Referral;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReferralService
{
    // aliasuri utile (opțional)
    private const SOURCE_ALIASES = [
        'fb' => 'facebook', 'facebook-app' => 'facebook', 'x' => 'twitter',
        'ig' => 'instagram', 'wa' => 'whatsapp', 't.me' => 'telegram',
        'wa.me' => 'whatsapp', 'lnkd' => 'linkedin',
    ];

    public function trackReferral(Request $request): ?Referral
    {
        // 1) Citește identificatori/sursă first-party (cookie > query)
        $clid     = $request->cookie('_sdclid') ?: $request->query('_sdclid') ?: (string) Str::uuid();
        $sdSource = $request->cookie('sd_source') ?: $request->query('sd_source');

        // 2) UTM (dacă există în URL)
        $utmSource   = $request->query('utm_source');
        $utmMedium   = $request->query('utm_medium');
        $utmCampaign = $request->query('utm_campaign');
        $utmTerm     = $request->query('utm_term');
        $utmContent  = $request->query('utm_content');

        // 3) Referer (poate lipsi)
        $referrerUrl  = $request->headers->get('referer'); // atenție: „referer” cu un singur r conform HTTP
        $referrerHost = $referrerUrl ? parse_url($referrerUrl, PHP_URL_HOST) : null;

        // 4) Determină sursa (prioritate: sd_source > utm_source > heuristica din host > direct)
        $source = $sdSource ?: $utmSource;
        if (!$source) {
            $source = $this->guessSourceFromHost($referrerHost) ?? 'direct';
        }
        $source = $this->normalizeSource($source);

        // 5) Trafic intern: ignoră DOAR dacă NU avem sursă explicită (sd/utm) și refererul este intern
        $hasExplicit = (bool) ($sdSource || $utmSource);
        if (!$hasExplicit && $this->isInternalReferrer($referrerHost)) {
            return null;
        }

        // 6) Salvează
        return Referral::create([
            'clid'           => $clid,
            'source'         => $source,
            'sd_source'      => $sdSource,
            'utm_source'     => $utmSource,
            'utm_medium'     => $utmMedium,
            'utm_campaign'   => $utmCampaign,
            'utm_term'       => $utmTerm,
            'utm_content'    => $utmContent,
            'referrer_url'   => $referrerUrl,
            'referrer_host'  => $referrerHost,
            'landing_path'   => '/'.ltrim($request->path(), '/'),
            'ip'             => $request->ip(),
            'user_agent'     => (string) $request->userAgent(),
            'full_url'       => $request->fullUrl(),
        ]);
    }

    /** Heuristică simplă pentru deducerea sursei din hostul refererului */
    private function guessSourceFromHost(?string $host): ?string
    {
        if (!$host) return null;
        $h = strtolower($host);
        $map = [
            'facebook' => ['facebook.com','m.facebook.com','l.facebook.com','fb.com'],
            'instagram'=> ['instagram.com'],
            'twitter'  => ['twitter.com','x.com','t.co'],
            'linkedin' => ['linkedin.com','lnkd.in'],
            'telegram' => ['t.me','telegram.org'],
            'whatsapp' => ['wa.me','whatsapp.com'],
            'google'   => ['google.','g.page','goo.gl'],
        ];
        foreach ($map as $src => $needles) {
            foreach ($needles as $n) if (str_contains($h, $n)) return $src;
        }
        return 'other';
    }

    private function normalizeSource(string $src): string
    {
        $src = strtolower($src);
        return self::SOURCE_ALIASES[$src] ?? $src;
    }

    private function isInternalReferrer(?string $refHost): bool
    {
        if (!$refHost) return false;
        $appHost = parse_url(config('app.url'), PHP_URL_HOST);
        $appHost = $appHost ? preg_replace('/^www\./', '', $appHost) : null;
        $refHost = preg_replace('/^www\./', '', $refHost);
        if (!$appHost) return false;

        // localhost dev relaxat
        $local = ['localhost','127.0.0.1','::1'];
        if (in_array($appHost, $local, true) && in_array($refHost, $local, true)) {
            return true;
        }
        return $appHost === $refHost;
    }

    public function getTrackingMessage(?Referral $referral): string
    {
        return $referral
            ? "Sursă înregistrată: {$referral->source}".($referral->referrer_host ? " ({$referral->referrer_host})" : '')
            : "Nu am putut identifica o sursă externă (trafic direct / referer blocat / intern).";
    }
}
