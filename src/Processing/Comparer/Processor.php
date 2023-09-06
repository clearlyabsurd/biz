<?php

namespace src\Processing\Comparer;

use src\Common\AbstractProcessor;

class Processor extends AbstractProcessor
{
    public function process()
    {
        // Сравнение цен, качества и сроков у покупателей и поставщиков.


//        $pidObj = $this->getCurrentProductId();
//        $request = (new Request($this->di, $pidObj['pid']))->send();
//        $response = (new Response($this->di, $request))->prepareData();
//
//        if (!empty($response)) {
//            return [
//                'code' => 0,
//                'pid' => $pidObj['pid'],
//                'file' => $pidObj['file'],
//                'response' => $response,
//            ];
//        }

        return [
            'code' => 1,
//            'pid' => $pidObj['pid'],
            'error' => 'Response is empty.',
        ];
    }
}
