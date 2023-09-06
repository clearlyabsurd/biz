<?php

namespace src\Common;

class Container
{
    /* @param Di $di */
    public $di;

    public function __construct()
    {
        $this->di = new Di();
        $this->init();
//         config validator...
    }

    public static function getConfig(): array
    {
        $configDefaultFileName = __DIR__ . '/../../config/default.php';

        if (!file_exists($configDefaultFileName)) {
            throw new \Exception('Default config not found');
        }

        return require($configDefaultFileName);
    }

    private function init()
    {
        $this->di->config = self::getConfig();
    }
}
