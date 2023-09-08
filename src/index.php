<?php

namespace src;

use \src\Common\App;
use src\Common\Helper\Logger;

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../vendor/autoload.php';

spl_autoload_register(function ($class_name) {
    include '.\\..\\' . $class_name . '.php';
});

Logger::log('index :: Start');

$app = new App();

$finishTime = time() + $app->di->config['platform']['timeout']; //1693855834
$stop = false;

while (true) {
//    $request = $_SERVER['REQUEST_URI']; // ? safety?

    $type = (isset($_GET['type']) && is_string($_GET['type'])) ? $_GET['type'] : null;
    $id = $_GET['id'] ?? null;

    try {
        switch ($type) {
            case 'trader':
                $app->traderProcess([$_REQUEST][0] ?? []);
                $stop = true;
//                $redirect = true;
                break;
            case 'comparer':
                $app->comparerProcess();
                break;
            case 'customer':
                $response = $app->customerProcess($id);
                $stop = $response['complete'] ?? false;
                break;
            case 'vendor':
                $response = $app->vendorProcess($id);
                $stop = $response['complete'] ?? false;
                break;
            default:
                $app->getBoard();
                $stop = true;
                break;
        }
    } catch (\Exception $e) {
        Logger::log('Exception: ' . $e->getMessage());
        $stop = true;
        // надо ли убивать процесс?
    }

    if (time() >= $finishTime || $stop || $id) {
        break;
    }
}

$timeCalc = microtime(true) - $_SERVER["REQUEST_TIME_FLOAT"];
Logger::log("index :: Finished! (time: $timeCalc s.)");

//if ($redirect) {
//    Logger::log("index :: Redirect to " . '');
//}

echo 'Finished!</br>';


