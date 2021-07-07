<?php

use Carbon\Carbon;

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
