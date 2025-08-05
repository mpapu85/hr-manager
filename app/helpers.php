<?php

if(!function_exists('prvaRecVelikoSlovo')) {
    function prvaRecVelikoSlovo($podatak)
    {
        return mb_strtoupper(mb_substr($podatak, 0, 1)) . mb_substr(svakaRecMalaSlova($podatak), 1);
    }


}


if(!function_exists('svakaRecPocetnoVelikoSlovo')) {
    function svakaRecPocetnoVelikoSlovo($podatak)
    {
        return mb_convert_case($podatak, MB_CASE_TITLE, "UTF-8");
    }
}

if(!function_exists('svakaRecMalaSlova')) {
    function svakaRecMalaSlova($podatak)
    {
        return mb_convert_case($podatak, MB_CASE_LOWER, "UTF-8");
    }
}








