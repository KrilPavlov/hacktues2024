<?php

use App\Models\FreeDelivery;
use App\Models\Item;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Cache;

function isOpen()
{
    $isWorkday = (now()->dayOfWeekIso <= 5);
    $start = new Carbon('8:30');
    $end = new Carbon('17:00');
    $isWorktime = (now()->greaterThan($start) && now()->lessThan($end));
    return ($isWorkday && $isWorktime);
}

function alt($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function cleanFilters($set)
{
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

    foreach (Cookie::get() as $name => $content) {
        if (substr($name, 0, 1) === "f") {
            \Cookie::forget($name);
            //            setcookie($name, null, -1, '/');
        }
    }

    session(['find' => $set]);
    //    $_SESSION['find'] = $set;
}

function convert($str)
{
    $en = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
    $bg = array('Понеделник', 'Вторник', 'Сряда', 'Четвъртък', 'Петък', 'Събота', 'Неделя', 'Януари', 'Февруари', 'Март', 'Април', 'Май', 'Юни', 'Юли', 'Август', 'Септември', 'Октомври', 'Ноември', 'Декември');

    return str_replace($en, $bg, $str);
}

function decode_string($text)
{
    return htmlspecialchars(preg_replace("/&#?[a-z0-9]+;/i", "", strip_tags(html_entity_decode($text))), ENT_XML1, 'UTF-8');
}

function removeVat($price)
{
    $final = $price / 1.2;
    return number_format(round($final, 2), 2, '.', '');
}

function priceFormat($price)
{
    return number_format(round($price, 2), 2, '.', '');
}

function removePercent($price, $percent)
{
    if ($percent == 0 || $percent > 100) {
        return $price;
    }

    return priceFormat($price * ((100 - $percent) / 100));
}

function addPercent($price, $percent)
{
    if ($percent == 0) {
        return $price;
    }

    $divider = 100 / $percent;
    $priceToAdd = $price / $divider;

    return priceFormat($price + priceFormat($priceToAdd));
}

function isB2b()
{
    // Check domain first - if on B2B domain, always return true
    if (isB2bDomain()) {
        return true;
    }

    // Fallback to session/auth check for main domain
    return (Auth::check() && (Auth::user()->isB2b() || Session::get('b2b-login')));
}

function isB2bDomain()
{
    return request()->getHost() === config('b2b.domain');
}

function convertCurrency($price, $currency = 'EUR')
{
    // Post-EUR adoption: no conversion needed
    return $price;
}

function getCurrencySymbol($currency = 'EUR')
{
    return '€';
}

function getCurrency()
{
    return 'EUR';
}

function getRate($currency = 'EUR')
{
    // Post-EUR adoption: no conversion needed
    return 1;
}

function getSvgIcon($path, $iconClass = "", $svgClass = "")
{
    $full_path = $path;
    if (! file_exists(public_path($path))) {
        return "<!-- SVG file not found: " . $path . " -->";
    }

    $svg_content = file_get_contents(public_path($path));

    $dom = new DOMDocument();
    $dom->loadXML($svg_content);

    // remove unwanted comments
    $xpath = new DOMXPath($dom);
    foreach ($xpath->query("//comment()") as $comment) {
        $comment->parentNode->removeChild($comment);
    }

    // add class to svg
    if (! empty($svgClass)) {
        foreach ($dom->getElementsByTagName("svg") as $element) {
            $element->setAttribute("class", $svgClass);
        }
    }

    // remove unwanted tags
    $title = $dom->getElementsByTagName("title");
    if ($title["length"]) {
        $dom->documentElement->removeChild($title[0]);
    }

    $desc = $dom->getElementsByTagName("desc");
    if ($desc["length"]) {
        $dom->documentElement->removeChild($desc[0]);
    }

    $defs = $dom->getElementsByTagName("defs");
    if ($defs["length"]) {
        $dom->documentElement->removeChild($defs[0]);
    }

    // remove unwanted id attribute in g tag
    $g =  $dom->getElementsByTagName("g");
    foreach ($g as $el) {
        $el->removeAttribute("id");
    }

    $mask =  $dom->getElementsByTagName("mask");
    foreach ($mask as $el) {
        $el->removeAttribute("id");
    }

    $rect =  $dom->getElementsByTagName("rect");
    foreach ($rect as $el) {
        $el->removeAttribute("id");
    }

    $path =  $dom->getElementsByTagName("path");
    foreach ($path as $el) {
        $el->removeAttribute("id");
    }

    $circle =  $dom->getElementsByTagName("circle");
    foreach ($circle as $el) {
        $el->removeAttribute("id");
    }

    $use =  $dom->getElementsByTagName("use");
    foreach ($use as $el) {
        $el->removeAttribute("id");
    }

    $polygon =  $dom->getElementsByTagName("polygon");
    foreach ($polygon as $el) {
        $el->removeAttribute("id");
    }

    $ellipse =  $dom->getElementsByTagName("ellipse");
    foreach ($ellipse as $el) {
        $el->removeAttribute("id");
    }

    $string = $dom->saveXML($dom->documentElement);

    // remove empty lines
    $string = preg_replace("/(^[\r\n]*|[\r\n]+)[\s\t]*[\r\n]+/", "\n", $string);

    $cls = array("svg-icon");

    if (! empty($iconClass)) {
        $cls = array_merge($cls, explode(" ", $iconClass));
    }

    return "<span class=\"" . implode(" ", $cls) . "\">" . $string . "</span>";
}

function getFree()
{
    $free = Setting::where('name', 'free')->first();

    if ($free && !isB2b()) {
        return $free->value;
    }

    return 0;
}

function hasFreeDelivery()
{
    if (isB2B()) {
        return false;
    }
    $products = Cart::content();
    $price = floatval(str_replace(',', '', Cart::total()));
    $cart_free_delivery = FreeDelivery::where('product_id', 0)->where('type', 0)->first();
    if ($cart_free_delivery && $cart_free_delivery->hasCartDiscount($price)) {
        return true;
    }
    foreach ($products as $cart_product) {
        $product = Item::find($cart_product->id);
        if ($product->hasFreeDelivery()) {
            return $product->hasFreeDelivery();
        }
    }
    return false;
}

function getItemVisibility()
{
    if (isB2b()) {
        // All and b2b
        return [0, 2];
    }

    // All and maxauto
    return [0, 1];
}

function customPasswordMailHash($mail, $password)
{
    return md5($mail . md5($password));
}


function convertInEur($price)
{
    // Post-EUR adoption: price is already in EUR
    return priceFormat($price) . ' €';
}
function convertInEurFloat($price)
{
    // Post-EUR adoption: price is already in EUR
    return priceFormat($price);
}

/**
 * Format price with dual currency display (EUR / BGN)
 *
 * @param float $eurPrice Price in EUR
 * @return string Formatted price: "10.00 € / 19.56 лв."
 */
function dualPriceFormat($eurPrice)
{
    $bgnPrice = $eurPrice * 1.95583;
    return number_format($eurPrice, 2) . ' € / ' . number_format($bgnPrice, 2) . ' лв.';
}

/**
 * Convert Bulgarian Cyrillic text to Latin transliteration
 *
 * @param string $value Text in Bulgarian Cyrillic
 * @return string Transliterated text in Latin
 */
function bgToLatin(string $value): string
{
    $map = [
        'а'=>'a','б'=>'b','в'=>'w','г'=>'g','д'=>'d','е'=>'e','ж'=>'zh','з'=>'z',
        'и'=>'i','й'=>'y','к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p',
        'р'=>'r','с'=>'s','т'=>'t','у'=>'u','ф'=>'f','х'=>'h','ц'=>'ts','ч'=>'ch',
        'ш'=>'sh','щ'=>'sht','ъ'=>'a','ь'=>'','ю'=>'yu','я'=>'ya',
    ];

    return strtr(mb_strtolower($value), $map);
}

/**
 * Get actual Latin brand name from Cyrillic input
 * Maps common automotive brand names in Cyrillic to their official Latin spellings
 *
 * @param string $value Text that might contain a brand name in Cyrillic
 * @return string|null The official Latin brand name if found, null otherwise
 */
function getBrandLatinName(string $value): ?string
{
    $brandMap = [
        'мерцедес' => 'mercedes',
        'мерседес' => 'mercedes',
        'mercedes' => 'mercedes',
        'бмв' => 'bmw',
        'ауди' => 'audi',
        'фолксваген' => 'volkswagen',
        'волксваген' => 'volkswagen',
        'тойота' => 'toyota',
        'санг йонг' => 'ssangyong',
        'санйонг' => 'ssangyong',
        'ссанйонг' => 'ssangyong',
        'хюндай' => 'hyundai',
        'хюндаи' => 'hyundai',
        'хундай' => 'hyundai',
        'исузу' => 'isuzu',
        'крайслър' => 'chrysler',
        'крайслер' => 'chrysler',
        'пежо' => 'peugeot',
        'порше' => 'porsche',
        'рено' => 'renault',
        'шкода' => 'skoda',
        'сузуки' => 'suzuki',
    ];

    $normalized = mb_strtolower(trim($value));
    return $brandMap[$normalized] ?? null;
}

