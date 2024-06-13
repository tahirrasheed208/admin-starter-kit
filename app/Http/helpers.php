<?php

if (! function_exists('phone_format')) {
    function phone_format(string $number = null)
    {
        $number = str_replace(' ', '', $number);
        $number = str_replace('(', '', $number);
        $number = str_replace(')', '', $number);
        $number = str_replace('-', '', $number);
        $number = str_replace('.', '', $number);

        return $number;
    }
}
