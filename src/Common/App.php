<?php

namespace src\Common;

use \src\Processing\Trader\Processor as TraderProcessor;
use \src\Processing\Board\Processor as BoardProcessor;
use \src\Processing\Customer\Processor as CustomerProcessor;
use \src\Processing\Vendor\Processor as VendorProcessor;
use \src\Processing\Comparer\Processor as ComparerProcessor;
use \src\Common\Helper\FileKeeper;

class App extends Container
{
    public function getBoard()
    {
        $response = (new BoardProcessor($this->di))->process();
        // validate response

        return json_encode([
            'code' => $response['code'],
            'count' => count($response['response'][0] ?? [])
        ]);
    }

    public function traderProcess(array $data)
    {
        $response = (new TraderProcessor($this->di, $data))->process();
        // validate response

        return json_encode([
            'code' => $response['code'],
            'count' => count($response['response'][0] ?? [])
        ]);
    }

    public function customerProcess(?string $id = null)
    {
        $response = (new CustomerProcessor($this->di, $id))->process();
        // validate response

        if (isset($response['code']) && isset($response['file'])) {
            FileKeeper::saveResponse($response);
        }

        return $response;
    }

    public function vendorProcess(?string $id = null)
    {
        $response = (new VendorProcessor($this->di, $id))->process();
        // validate response

        if (isset($response['code']) && isset($response['file'])) {
            FileKeeper::saveResponse($response);
        }

        return $response;
    }

    public function comparerProcess()
    {
        return '';
    }

    public function notifyProcess()
    {

    }

}
