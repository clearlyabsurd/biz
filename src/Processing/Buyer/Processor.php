<?php

namespace src\Processing\Buyer;

use src\Common\AbstractProcessor;
use src\Common\Di;
use src\Common\Helper\Logger;
use src\Common\Validator;

class Processor extends AbstractProcessor
{
    /* @param array $post */
    public $data;

    public function __construct(Di $di, array $data = [])
    {
        parent::__construct($di);
        $this->data = $data;
    }

    public function process()
    {
        try {
            $this->validateRequestData();

            if (!empty($pidObj)) {
                $request = (new Request($this->di, $pidObj['pid']))->send();
                $response = (new Response($this->di, $request))->prepareData();

                if (!empty($response)) {
                    return [
                        'code' => 0,
                        'pid' => $pidObj['pid'],
                        'file' => $pidObj['file'],
                        'complete' => true,
                        'response' => $response,
                    ];
                }
            }
        } catch (\Exception $e) {
            Logger::log('Exception: ' . $e->getMessage());
        }

        return array_filter([
            'code' => 1,
            'pid' => $pidObj['pid'] ?? null,
            'file' => $pidObj['file'] ?? null,
            'complete' => true,
            'error' => 'Response is empty.',
        ]);
    }

    private function validateRequestData()
    {
        if (empty($this->data['post']) || empty($this->data['get'])) {
            throw new \Exception('[post] and [get] data is required');
        }

        if (!Validator::isNumeric($data['post']['count'] ?? null)) {
            throw new \Exception('[post][count] must be positive int value');
        }

        foreach (['vendor', 'pid', 'buyer', 'verdor_price', 'buyer_price', 'buyer_quality', 'sid',] as $value) {
            if (!Validator::isNumeric($data['get'][$value])) {
                throw new \Exception($value . ' must be positive numeric value');
            }
        }
    }
}

//vendor, pid, buyer, verdor_price, buyer_price, buyer_quality sid