<?php

namespace src\Common\Helper;

use src\Common\Container;

class Logger
{
    public static function log(string $message)
    {
        $config = Container::getConfig();
        $date = new \DateTime();
        $fn = $date->format('Y-m-d');
        $file = $_SERVER['DOCUMENT_ROOT'] . $config['platform']['log_dir'] . $fn . '.log';

        file_put_contents(
            $file,
            sprintf(
                '[%s] %s',
                $date->format('d-m-Y H:i:s.u'),
                $message . PHP_EOL
            ),
            FILE_APPEND | LOCK_EX
        );
    }
}
