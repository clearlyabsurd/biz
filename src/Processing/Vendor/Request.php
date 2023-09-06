<?php

namespace src\Processing\Vendor;

use src\Common\AbstractRequest;
use src\Common\Di;

class Request extends AbstractRequest
{
    private $page;

    public function __construct(Di $di, string $id, int $page = 1)
    {
        parent::__construct($di, $id);
        $this->page = $page;
    }

    public function getUrl(): string
    {
        return sprintf(
            '%s/units/vendor/select?id=%s&product=%s&p=%s',
            $this->di->config['base_url'],
            $this->sid,
            $this->pid,
            $this->page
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
                'vendors' => 'global',
                'product' => $this->pid,
                'newFilter' => '<days_0.0',
                'p' => 1,
                '$scene' => 'vendor',
                'sort' => 'total_cost',
                '$post' => '',
            ]
        ];
    }
}
