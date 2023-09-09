<?php

namespace src\Processing\Trader;

use src\Common\AbstractProcessor;
use src\Common\Di;
use src\Common\Helper\Logger;
use src\Common\Validator;

class Processor extends AbstractProcessor
{
    /* @param array $request */
    public $request;

    /**
     * @throws \Exception
     */
    public function __construct(Di $di, array $request = [])
    {
        parent::__construct($di);
        $this->request = $request ?? [];
    }

    public function process()
    {
        echo '<pre>';
        var_dump(print_r($this->request));

        try {
            $this->validateRequestData();

            for ($i = 0; $i < $this->request['i']; $i++) {
                $requestBuy = (new BuyRequest($this->di, $this->request))->send();
                Logger::log('TraderProcessor: buy done. Response data' . json_encode($this->request));
//                sleep(1);

                $requestSell = (new SellRequest($this->di, $this->request))->send();
                Logger::log('TraderProcessor: sell done. Response data' . json_encode($this->request));

//                sleep(3);



//                $response = (new Response($this->di, $request))->prepareData();
            }
            header($this->di->config['platform']['index_root'] . 'index.php');
        } catch (\Exception $e) {
            Logger::log('Exception: ' . $e->getMessage());
        }

        if (!empty($response)) {
            return [
                'code' => 0,
                'pid' => $pidObj['pid'] ?? null,
                'file' => $pidObj['file'] ?? null,
                'complete' => true,
                'response' => $response,
            ];
        }

        return array_filter([
            'code' => 1,
            'pid' => $pidObj['pid'] ?? null,
            'file' => $pidObj['file'] ?? null,
            'complete' => true,
            'error' => 'Response is empty.',
        ]);
    }

    private function validateRequestData(): void
    {
        foreach ([
            'i', 'count', 'pid', 'pid', 'v_sid', 'v_count', 'v_q', 'v_price', 'c_sid', 'c_count', 'c_q', 'c_price'
                 ] as $value) {
            if (!Validator::isNumeric($this->request[$value])) {
                throw new \Exception($value . ' must be positive numeric value');
            }
        }
    }
}
/*

index.php?type=trader&pid=7&sid=1369753&
v_sid=353572&v_count=507&v_q=15.69&v_price=11000&
c_sid=1198266&c_count=37675&c_q=15&c_price=11363.62

form_data: count: 1 int, i - times
 */

//vendor, pid, buyer, verdor_price, buyer_price, buyer_quality sid