<?php

namespace src\Processing\Trader;

use src\Common\AbstractRequest;
use src\Common\Di;

class SellRequest extends AbstractRequest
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

    public function getUrl(): string
    {
        return sprintf(
            '%s/units/vendor/findcustomer/?product=%s&id=%s',
            $this->di->config['base_url'],
            $this->request['pid'],
            $this->request['sid']
        );
    }

    public function getOptions(): array
    {
        return [
            'form_params' => [
                sprintf('vendorPurchase[%s]', $this->request['c_sid']) => $this->request['count'],
                sprintf('price[%s]', $this->request['c_sid'])  => $this->request['c_price'],
                sprintf('quality[%s]', $this->request['c_sid']) => $this->request['c_q'],
                'vendorId[0]' => $this->request['c_sid'],
                'p' => 1,
                'sort' => '-total_cost',
                '$post' => 'on',
            ]
        ];
    }
}
