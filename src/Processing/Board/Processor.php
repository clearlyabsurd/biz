<?php

namespace src\Processing\Board;

use src\Common\AbstractProcessor;
use src\View\ViewEngine;

class Processor extends AbstractProcessor
{
    public function process()
    {
        $res = $this->getCustomersAndVendorsData();

        if (empty($res)) {
            ViewEngine::render($res, 'template');
            return [
                'code' => 1,
                'error' => 'Response is empty.',
            ];
        }

        ViewEngine::render($res, 'board');

        return [
            'code' => 0,
            'response' => $res,
        ];
    }
}
