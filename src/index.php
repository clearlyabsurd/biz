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
    $pid = (isset($_GET['pid']) && is_numeric($_GET['pid'])) ? $_GET['pid'] : null;

    switch ($type) {
        case 'buyer':
            $app->buyerProcess(['post' => $_POST, 'get' => $_GET]);
            break;
        case 'comparer':
            $app->comparerProcess();
            break;
        case 'customer':
            $response = $app->customerProcess($pid);
            $stop = $response['complete'] ?? false;
            break;
        case 'vendor':
            $response = $app->vendorProcess($pid);
            $stop = $response['complete'] ?? false;
            break;
        default:
//            $filename = $_SERVER['DOCUMENT_ROOT'] .'/temp/customer/46.json';
//            echo print_r([
//                time() - filemtime($filename),
//
//                date("F d Y H:i:s.", filectime($filename))
//            ], true);
            $app->getBoard();
            $stop = true;
            break;
    }

    if (time() >= $finishTime || $stop || $pid) {
        Logger::log(('check flag: ') . ($stop ? 'true' : 'false'));
        break;
    }
}

$timeCalc = microtime(true) - $_SERVER["REQUEST_TIME_FLOAT"];
Logger::log("index :: Finished! (time: $timeCalc s.)");
echo 'Finished!</br>';


