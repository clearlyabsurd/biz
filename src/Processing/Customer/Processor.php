<?php

namespace src\Processing\Customer;

use src\Common\AbstractProcessor;

class Processor extends AbstractProcessor
{
    public function process()
    {
        $pidObj = $this->getCurrentProductId();

        if (!empty($pidObj)) {
            $request = (new Request($this->di, $pidObj['pid']))->send();
            $response = (new Response($this->di, $request))->prepareData();

            if (!empty($response)) {
                return [
                    'code' => 0,
                    'pid' => $pidObj['pid'],
                    'file' => $pidObj['file'],
                    'response' => $response,
                ];
            }
        }

        if (empty($pidObj) || end($this->di->config['products']) === $pidObj['pid']) {
            $complete = true;
        }

        return array_filter([
            'code' => 1,
            'pid' => $pidObj['pid'] ?? null,
            'file' => $pidObj['file'] ?? null,
            'complete' => $complete ?? false,
            'error' => 'Response is empty.',
        ]);
    }
}
