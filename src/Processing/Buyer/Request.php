<?php

namespace src\Processing\Buyer;

use src\Common\AbstractRequest;

class Request extends AbstractRequest
{
    public function getUrl(): string
    {
        return sprintf(
            '%s/units/vendor/select/?id=%s',
            $this->di->config['base_url'],
            $this->di->config['products'][$this->pid]['sid']
        );
    }

    public function getMethod(): string
    {
        return 'POST';
    }

    public function getOptions(): array
    {
        return [
            'form_params' => [
                'vendor' => '',
                'replace' => '',
                'supplySize' => '?',
                'product[0]' => '84',
                'selected[84]' => 'on',
                'price[0]' => '477',
                'p' => 1,
                '$scene' => 'products',
                'sort' => 'null',
                '$post' => 'on',
            ]
        ];
    }
}
