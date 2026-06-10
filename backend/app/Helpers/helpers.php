<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

if (!function_exists('configSite')) {

    function configSite($key = null)
    {
        static $data = null;

        if ($data === null) {
            $data = [
                'config' => DB::table('configs')->first(),
                'tels' => DB::table('config_tels')->get(),
                'socials' => DB::table('config_socials')->get(),
            ];
        }

        return $key ? ($data[$key] ?? null) : $data;
    }

}

// ✅ Quand vider le cache
// Quand tu modifies les configs depuis l’admin :
// Cache::forget('site_config');
// composer dump-autoload -o

if (!function_exists('formatEventDate')) {

    function formatEventDate($date1, $date2 = null)
    {
        $d1 = Carbon::parse($date1);

        /*
        |--------------------------------------------------------------------------
        | Si date2 est null
        |--------------------------------------------------------------------------
        */
        if (empty($date2)) {
            return $d1->locale('fr')->translatedFormat(
                'l j F Y'
            );
        }

        $d2 = Carbon::parse($date2);

        /*
        |--------------------------------------------------------------------------
        | Même jour
        |--------------------------------------------------------------------------
        */
        if ($d1->isSameDay($d2)) {

            return $d1->locale('fr')->translatedFormat(
                'l j F Y'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Même mois + même année
        |--------------------------------------------------------------------------
        */
        if (
            $d1->month === $d2->month &&
            $d1->year === $d2->year
        ) {

            return 'Du ' .
                $d1->day .
                ' au ' .
                $d2->locale('fr')->translatedFormat('j F') .
                ' ' .
                $d1->year;
        }

        /*
        |--------------------------------------------------------------------------
        | Même année
        |--------------------------------------------------------------------------
        */
        if ($d1->year === $d2->year) {

            return 'Du ' .
                $d1->locale('fr')->translatedFormat('j F') .
                ' au ' .
                $d2->locale('fr')->translatedFormat('j F') .
                ' ' .
                $d1->year;
        }

        /*
        |--------------------------------------------------------------------------
        | Fallback complet
        |--------------------------------------------------------------------------
        */
        return 'Du ' .
            $d1->locale('fr')->translatedFormat('l j F Y') .
            ' au ' .
            $d2->locale('fr')->translatedFormat('l j F Y');
    }
}

if (!function_exists('isEventAvailable')) {

    function isEventAvailable($date2)
    {
        if (!$date2) {
            return false;
        }

        $today = now()->startOfDay();

        $endDate = Carbon::parse($date2)->startOfDay();

        return $endDate->greaterThanOrEqualTo($today);
    }
}

if (!function_exists('getEventStatus')) {

    function getEventStatus($date1, $date2 = null)
    {
        $today = now()->startOfDay();

        $start = Carbon::parse($date1)->startOfDay();

        // Si date2 est null, on considère que l'événement dure uniquement le jour de date1
        $end = $date2
            ? Carbon::parse($date2)->startOfDay()
            : $start->copy();

        /*
        |--------------------------------------------------------------------------
        | Événement à venir
        |--------------------------------------------------------------------------
        */
        if ($today->lt($start)) {

            return [
                'status' => 'upcoming',
                'label' => 'Événement à venir'
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Événement en cours
        |--------------------------------------------------------------------------
        */
        if (
            $today->greaterThanOrEqualTo($start) &&
            $today->lessThanOrEqualTo($end)
        ) {

            return [
                'status' => 'ongoing',
                'label' => 'Événement en cours'
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Événement terminé
        |--------------------------------------------------------------------------
        */
        return [
            'status' => 'done',
            'label' => 'Événement terminé'
        ];
    }
}

if (!function_exists('formatPriceFcfa')) {

    function formatPriceFcfa($price)
    {
        if ($price === null) {
            return 0;
        }

        return number_format($price, 0, ',', '.');
    }

}