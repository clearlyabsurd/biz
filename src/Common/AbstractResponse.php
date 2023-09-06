<?php

namespace src\Common;

abstract class AbstractResponse
{
    /* @param Di $di */
    public $di;

    /* @param string $raw */
    public $raw;

    public function __construct(Di $di, string $raw)
    {
        $this->di = $di;
        $this->raw = $raw;

//         validate

    }

    public static function make(array $response)
    {
        return json_encode($response);
    }

    abstract public function prepareData(): array;

    protected static function preparePrice(string $price): float
    {
        return (float) trim(str_replace(' ', '', $price));
    }
}
