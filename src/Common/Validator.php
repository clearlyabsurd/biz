<?php


namespace src\Common;


class Validator
{
    public static function isNumeric($value = null): bool
    {
        return !empty($value)
            && is_numeric($value)
            && ((int) ($value)) > 0
        ;
    }
}
