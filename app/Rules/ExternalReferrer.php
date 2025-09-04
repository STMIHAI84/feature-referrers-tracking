<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

class ExternalReferrer implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $referrerHost = parse_url($value, PHP_URL_HOST);
        $appHost      = parse_url(config('app.url'), PHP_URL_HOST);

        if (!$referrerHost || !$appHost) {
            $fail('Referrer invalid.');
            return;
        }

        // normalizează (fără www., lowercase)
        $referrerHost = preg_replace('/^www\./', '', strtolower($referrerHost));
        $appHost      = preg_replace('/^www\./', '', strtolower($appHost));

        // ignoră în dev/local
        $localHosts = ['localhost','127.0.0.1','::1'];
        if (in_array($referrerHost, $localHosts, true) && in_array($appHost, $localHosts, true)) {
            return;
        }

        if ($referrerHost === $appHost) {
            $fail('Referrer-ul intern nu poate fi înregistrat.');
        }
    }
}
