<?php

namespace src\Processing\Vendor;

use src\Common\AbstractProcessor;
use src\Common\Helper\Logger;

class Processor extends AbstractProcessor
{
    public function process()
    {
        $idObj = $this->getCurrentProductId('vendor');

        if (!empty($idObj)) {
            $pages = 1;
            $response = [];

            for ($p = 1; $p <= $pages; $p++) {
                $request = (new Request($this->di, $idObj['id'], $p))->send();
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
                    sprintf('Vendor:: Товар %s [%s] (для магазина %s) не найден у поставщиков.',
                        $this->di->config['products'][$idObj['pid']]['name'],
                        $idObj['pid'],
                        $idObj['sid'],
                    )
                );
            }

            if (empty($idObj) || end($this->di->config['storeplaces']) === $idObj['id']) {
                $complete = true;
            }

            return [
                'code' => 0,
                'id' => $idObj['id'],
                'pid' => $idObj['pid'],
                'sid' => $idObj['sid'],
                'file' => $idObj['file'],
                'complete' => $complete ?? false,
                'response' => $response,
            ];
        }

        return array_filter([
            'code' => 1,
            'complete' => true,
            'error' => 'Response is empty.',
        ]);
    }
}
