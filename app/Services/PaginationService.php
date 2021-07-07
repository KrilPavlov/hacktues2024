<?php


namespace App\Services;


class PaginationService
{
    public function getPages($page, $allPages)
    {
        if(in_array($page, array(1,2))) $pages = array(1,5);
        elseif($page >= $allPages-2) $pages = array($allPages-4, $allPages);
        else $pages = array($page-2, $page+2);

        if($pages[0] < 1) $pages[0] = 1;
        if($pages[1] > $allPages) $pages[1] = $allPages;

        return $pages;
    }
}
