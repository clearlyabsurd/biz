<?php

namespace src\Processing\Customer;

use src\Common\AbstractProcessor;

class Processor extends AbstractProcessor
{
    /**
     * @throws \Exception
     */
    public function process()
    {
        $idObj = $this->getCurrentProductId();

        if (!empty($idObj)) {
            $request = (new Request($this->di, $idObj['id']))->send();
            $response = (new Response($this->di, $request))->prepareData();

            if (!empty($response)) {
                return [
                    'code' => 0,
                    'id' => $idObj['id'],
                    'pid' => $idObj['pid'],
                    'sid' => $idObj['sid'],
                    'file' => $idObj['file'],
                    'response' => $response,
                ];
            }
        }

        if (empty($idObj) || end($this->di->config['products']) === $idObj['pid']) {
            $complete = true;
        }

        return array_filter([
            'code' => 1,
            'pid' => $idObj['pid'] ?? null,
            'file' => $idObj['file'] ?? null,
            'complete' => $complete ?? false,
            'error' => 'Response is empty.',
        ]);
    }
}
