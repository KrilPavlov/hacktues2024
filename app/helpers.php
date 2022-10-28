<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;

function isOpen() {
    $isWorkday = (now()->dayOfWeekIso <= 5);
    $start = new Carbon('8:30');
    $end = new Carbon('17:00');
    $isWorktime = (now()->greaterThan($start) && now()->lessThan($end));
    return ($isWorkday && $isWorktime);
}

function alt($str){
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function cleanFilters($set){
    \Cookie::queue(\Cookie::forget('manufacturer'));
    \Cookie::queue(\Cookie::forget('color'));
    \Cookie::queue(\Cookie::forget('brand'));
    \Cookie::queue(\Cookie::forget('model'));
    \Cookie::queue(\Cookie::forget('reating'));
    \Cookie::queue(\Cookie::forget('fprice'));
    \Cookie::queue(\Cookie::forget('tprice'));
    \Cookie::queue(\Cookie::forget('order'));

    /*setcookie("manufacturer", null, -1, '/');
    setcookie("color", null, -1, '/');
    setcookie("brand", null, -1, '/');
    setcookie("model", null, -1, '/');
    setcookie("reating", null, -1, '/');
    setcookie("fprice", null, -1, '/');
    setcookie("tprice", null, -1, '/');
    setcookie("order", null, -1, '/');*/

    foreach(Cookie::get() as $name => $content){
        if(substr($name, 0, 1) === "f"){
            \Cookie::forget($name);
//            setcookie($name, null, -1, '/');
        }
    }

    session(['find' => $set]);
//    $_SESSION['find'] = $set;
}

function convert($str){
    $en = array('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday','January','February','March','April','May','June','July','August','September','October','November','December');
    $bg = array('Понеделник','Вторник','Сряда','Четвъртък','Петък','Събота','Неделя','Януари','Февруари','Март','Април','Май','Юни','Юли','Август','Септември','Октомври','Ноември','Декември');

    return str_replace($en, $bg, $str);
}

function decode_string($text) {
    return htmlspecialchars(preg_replace("/&#?[a-z0-9]+;/i","",strip_tags(html_entity_decode($text))), ENT_XML1, 'UTF-8');
}

function removeVat($price) {
    $final = $price / 1.2;
    return number_format(round($final, 2), 2, '.', '');
}

function priceFormat($price) {
    return number_format(round($price, 2), 2, '.', '');
}

function removePercent($price, $percent) {
    if ($percent == 0) {
        return $price;
    }

    return $price * ((100 - $percent) / 100);
}

function isB2b() {
    return (Auth::check() && (Auth::user()->isB2b() || Session::get('b2b-login')));
}

function convertCurrency($price, $currency = 'BGN') {
    // TODO seperate dependency on function - change the currency param to rate instead. Should fix in all places that the function is called
    $rate = getRate($currency);

    return $price / $rate;
}

function getCurrencySymbol($currency = 'BGN') {
    if ($currency == 'EUR') {
        return '&euro;';
    }

    return 'лв.';
}

function getRate($currency = 'BGN') {
    // TODO extract maps to config
    $map = [
        'BGN' => 1,
        'EUR' => config('website.eur_bgn_rate')
    ];

    if (array_key_exists($currency, $map)) {
        return $map[$currency];
    }

    return 1;
}
