<?php

namespace src\Common;

use \src\Processing\Buyer\Processor as BuyerProcessor;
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

    public function buyerProcess(array $data)
    {
        $response = (new BuyerProcessor($this->di, $data))->process();
        // validate response

        return json_encode([
            'code' => $response['code'],
            'count' => count($response['response'][0] ?? [])
        ]);
    }

    public function customerProcess(?int $pid = null)
    {
        $response = (new CustomerProcessor($this->di, $pid))->process();
        // validate response

        if (isset($response['code']) && isset($response['file'])) {
            FileKeeper::saveResponse($response);
        }

        return $response;
    }

    public function vendorProcess(?int $pid = null)
    {
        $response = (new VendorProcessor($this->di, $pid))->process();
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
