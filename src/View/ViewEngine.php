<?php

namespace src\View;

use src\Common\Container;
use src\Common\Helper\Logger;

class ViewEngine
{
    public static function init()
    {
        include_once('View/templates/template.php');
    }

    public static function render(array $data, string $view)
    {
        Logger::log('ViewEngine:: render ' . $view);

        self::init();
        include_once('View/templates/' . $view . '.php');
    }

    public static function getConfig(): array
    {
        return Container::getConfig();
    }
}
