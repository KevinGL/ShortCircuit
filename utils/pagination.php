<?php

function savePrevPage()
{
    if(!str_contains($_SERVER['HTTP_REFERER'], "home.php"))
    {
        return;
    }

    $page = substr($_SERVER['HTTP_REFERER'], strpos($_SERVER['HTTP_REFERER'], "?page=") + 6);
    $_SESSION["prev_page"] = $page;
}