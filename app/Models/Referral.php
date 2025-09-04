<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Referral extends Model
{
    // dacă vrei să fii 100% explicit:
    // protected $table = 'referrals';

    protected $fillable = [
        // click / surse
        'clid',
        'source',
        'sd_source',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content',
        'gclid',
        'fbclid',
        'ttclid',

        // referrer / request
        'referrer_url',
        'referrer_host',
        'landing_path',
        'ip',
        'user_agent',
        'full_url',
    ];

    // poți folosi fie metoda casts(), fie proprietatea $casts; păstrez varianta ta
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /** host fără www. (pt. afișare/filtrare) */
    protected function referrerDomain(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->referrer_host
                ? preg_replace('/^www\./', '', $this->referrer_host)
                : null
        );
    }

    /** doar trafic extern; normalizează ambele host-uri (fără www.) */
    public function scopeExternal($query)
    {
        $appHost = parse_url(config('app.url'), PHP_URL_HOST);
        $appHost = $appHost ? preg_replace('/^www\./', '', $appHost) : null;

        return $query
            ->whereNotNull('referrer_host')
            ->when($appHost, function ($q) use ($appHost) {
                $q->whereRaw(
                    "REPLACE(referrer_host, 'www.', '') <> ?",
                    [$appHost]
                );
            });
    }

    /** filtrare după un domeniu (case-insensitive) */
    public function scopeFromDomain($query, string $domain)
    {
        return $query->where('referrer_host', 'like', '%'.strtolower($domain).'%');
    }

    /** exemple de scope-uri utile în admin */
    public function scopeFromSource($query, string $src)
    {
        return $query->where('source', $src);
    }

    public function scopeHasUtm($query)
    {
        return $query->whereNotNull('utm_source');
    }
}
