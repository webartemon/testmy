<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Request;

function urlFull()
{
    return Request::fullUrl();
}

function pageSubTitle()
{
    return request('pageQuery') ? ' | Стр: ' . preg_replace("/[^0-9]/", "", request('pageQuery')) : '';
}

function redirectPage($query, $route)
{
    $page = request('pageQuery');

    if ($page > $query->lastPage()) {
        abort(404);
    }

    if ($page != null and $page <= 1) {
        return redirect_now($route);
    }
}

function dateFormat($a)
{
    $a = strtotime($a, false);

    date_default_timezone_set('Europe/Kyiv');
    $ndate = date('d.m.Y', $a);
    $ndate_time = date('H:i', $a);
    $ndate_exp = explode('.', $ndate);
    $nmonth = [
        1 => 'января',
        2 => 'февраль',
        3 => 'марта',
        4 => 'апреля',
        5 => 'мая',
        6 => 'июня',
        7 => 'июля',
        8 => 'августа',
        9 => 'сентября',
        10 => 'октября',
        11 => 'ноября',
        12 => 'декабря',
    ];

    foreach ($nmonth as $key => $value) {
        if ($key == intval($ndate_exp[1])) {
            $nmonth_name = $value;
        }
    }

    if ($ndate == date('d.m.Y')) {
        return 'сегодня в ' . $ndate_time;
    } elseif ($ndate == date('d.m.Y', strtotime('-1 day'))) {
        return 'вчера в ' . $ndate_time;
    } else {
        // return $ndate_exp[0].' '.$nmonth_name.' '.$ndate_exp[2].' в '.$ndate_time;
        return $ndate_exp[0] . ' ' . $nmonth_name . ' ' . $ndate_exp[2];
    }
}

function formatSize($size)
{
    $units = [' Б', ' Кб', ' Мб', ' Гб', ' Тб'];
    for ($i = 0; $size >= 1024 && $i < 4; $i++) {
        $size /= 1024;
    }

    return round($size, 2) . $units[$i];
}

function share($title)
{
    return view('layouts.share', compact('title'));
}

function clearArtist($artist)
{
    $artist = htmlspecialchars_decode($artist);

    return str_replace([', ', ',', ' Feat. ', ' feat. ', ' Feat ', ' feat ', ' Ft. ', ' ft. ', ';', ' & & ', ' &amp; &amp; ', ' &amp; ', ' Vs. ', ' vs. ', ' Vs ', ' vs ', ' and ', ' AND ', ' And '], ' & ', trim($artist));
}

function clearTitle($title)
{
    $title = htmlspecialchars_decode($title);

    return str_replace([' Feat. ', ' feat. ', ' Ft. ', ' ft. ', ' & & ', ' &amp; &amp; ', ' &amp; ', ' Vs. '], ' & ', trim($title));
}

function shorten_number($number, $precision = 1)
{
    if ($number < 1000) {
        return $number;
    }

    $units = ['', 'K', 'M', 'kkk'];
    $power = floor((strlen($number) - 1) / 3);
    $unit = isset($units[$power]) ? $units[$power] : 'kkk+';

    $shortened = round($number / pow(1000, $power), $precision);

    return $shortened . $unit;
}

function redirect_now($url, $code = 302)
{
    try {
        \App::abort($code, '', ['Location' => $url]);
    } catch (\Exception $exception) {
        $previousErrorHandler = set_exception_handler(function () {
        });
        restore_error_handler();
        call_user_func($previousErrorHandler, $exception);
        die;
    }
}

function getCover($item, $type, $size = 'big')
{

    $images = false;

    if ($type == 'artists') {
        if (file_exists('cover/artists/' . slug($item['name']) . '/' . slug($item['name']) . '_' . $size . '.webp')) {
            $images = '/cover/artists/' . slug($item['name']) . '/' . slug($item['name']) . '_' . $size . '.webp';
        } else {
            $images = '/images/default.webp';
        }
    }

    if ($type == 'categories' and $item['cover'] == 'yes') {
        $images = '/cover/categories/' . $item['slug'] . '/' . $item['slug'] . '_' . $size . '.webp';
    }

    if ($type == 'music') {
        if (file_exists('cover/music/' . slug($item->artist . '-' . $item->title) . '/' . slug($item->artist . '-' . $item->title) . '_' . $size . '.webp')) {
            $images = '/cover/music/' . slug($item->artist . '-' . $item->title) . '/' . slug($item->artist . '-' . $item->title) . '_' . $size . '.webp';
        }
    }

    if ($type == 'music' and !$images) {
        $name = $item->artists()->whereNotNull('cover')->first();

        if ($name && file_exists(public_path(
                $path = 'cover/artists/' . slug($name->name) . '/' . slug($name->name) . '_' . $size . '.webp'
            ))) {
            $images = '/' . $path;
        }
    }

    return Cache::remember(md5($images . $size . $type), Carbon::now()->addMinutes(config('cache.time')), function () use ($images, $size, $type, $item) {

        if (!$images) {
            $images = '/images/default.webp';
        }
        return $images;
    });

}

function sendTelegram($text)
{
    if (!empty(config('app.telegram_bot'))) {

        $url = "https://api.telegram.org/bot".config('app.telegram_bot')."/sendMessage";

        $data = [
            'chat_id' => config('app.telegram_chat'),
            'text' => $text,
            'parse_mode' => 'HTML'
        ];

        file_get_contents($url . '?' . http_build_query($data));
    }
}

function plural_form($n, $forms)
{
    //plural_form(10, ['секунду', 'секунды', 'секунд'])
    return $n % 10 == 1 && $n % 100 != 11 ? $forms[0] : ($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 10 || $n % 100 >= 20) ? $forms[1] : $forms[2]);
}

function stringToColor($string)
{
    $hash = md5($string);

    return '#' . substr($hash, 0, 6);
}

function expiresDay($date)
{
    if (!$date) {
        return 0;
    }

    $now = Carbon::now();
    $expire = Carbon::parse($date);

    return (int)$now->diffInDays($expire);
}

function decrypt_url($hash, $key)
{

    if (str_starts_with($hash, '#')) {
        $hash = substr($hash, 1);
    }

    $data = $hash;

    foreach (array_reverse(str_split($key)) as $x) {
        $parts = explode($x, $data);
        $parts = array_reverse($parts);
        $data = implode($x, $parts);
    }

    return base64_decode($data);
}

function getId(): int
{
    if (!isset($_COOKIE['user_uid'])) {

        $userId = random_int(1000000, 9999999);

        setcookie(
            'user_uid',
            $userId,
            time() + (60 * 60 * 24 * 30), // 30 дней
            '/',
            '',
            false,
            true
        );

    } else {
        $userId = $_COOKIE['user_uid'];
    }

    return (int)$userId;
}