<?php

namespace src\Processing\Vendor;

use src\Common\AbstractProcessor;
use src\Common\Helper\Logger;

class Processor extends AbstractProcessor
{
    public function process()
    {
        $pidObj = $this->getCurrentProductId('vendor');

        if (!empty($pidObj)) {
            $pages = 1;
            $response = [];

            for ($p = 1; $p <= $pages; $p++) {
                $request = (new Request($this->di, $pidObj['pid'], $p))->send();
                $responseObj = new Response($this->di, $request);
                $response = array_merge($response, $responseObj->prepareData());

                if ($pages === 1 &&
                    (!$this->di->config['vendor']['only_first_page']) || $this->id)
                {
                    $pages = $responseObj->getPages();
                }
            }

            if (empty($response)) {
                Logger::log(
                    sprintf('Vendor:: Товар %s [%s] не найден у поставщиков.',
                        $this->di->config['products'][$pidObj['pid']]['name'],
                        $pidObj['pid']
                    )
                );
            }

            if (empty($pidObj) || end($this->di->config['products']) === $pidObj['pid']) {
                $complete = true;
            }

            return [
                'code' => 0,
                'pid' => $pidObj['pid'],
                'file' => $pidObj['file'],
                'complete' => $complete ?? false,
                'response' => $response,
            ];
        }

        return array_filter([
            'code' => 1,
            'pid' => $pidObj['pid'] ?? null,
            'complete' => true,
            'error' => 'Response is empty.',
        ]);
    }
}
