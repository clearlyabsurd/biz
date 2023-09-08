<?php

namespace src\Processing\Trader;

use src\Common\AbstractRequest;
use src\Common\Di;
use src\Common\Helper\Logger;

class BuyRequest extends AbstractRequest
{
    /* @param array $request */
    public $request;

    /**
     * @throws \Exception
     */
    public function __construct(Di $di, array $request = [])
    {
        parent::__construct($di);
        $this->request = $request;
    }

    public function getUrl(): string
    {
        return sprintf(
            '%s/units/vendor/select/?id=%s',
            $this->di->config['base_url'],
            $this->request['sid']
        );
    }

    public function getOptions(): array
    {
        $data = [
            'form_params' => [
                'vendor' => $this->request['v_sid'],
                'replace' => '',
                'supplySize' => '1',
                'product[0]' => $this->request['pid'],
                sprintf('selected[%s]', $this->request['pid']) => 'on',
                'price[0]' => $this->request['v_price'],
                'purchase[0]' => $this->request['count'],
                'p' => '1',
                '$scene' => 'products',
                'sort' => 'null',
                '$post' => 'on',
            ]
        ];

        Logger::log('TraderProcessor: getOptions response data' . json_encode($data));
        return $data;
    }
}
