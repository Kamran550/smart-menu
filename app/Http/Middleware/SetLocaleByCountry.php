<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use GeoIP;

class SetLocaleByCountry
{
    public function handle($request, Closure $next)
    {
        // Kullanıcının ülkesini tespit et
        $country = GeoIP::getLocation()->country;

        // Ülkeye göre dil ayarını yap
        if ($country == 'AZ') {
            App::setLocale('az');
        } else {
            App::setLocale('az'); // Varsayılan dil İngilizce
        }

        return $next($request);
    }
}
