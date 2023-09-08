<?php

namespace src\Processing\Customer;

use src\Common\AbstractRequest;

class Request extends AbstractRequest
{
    public function getUrl(): string
    {
        return sprintf(
            '%s/units/vendor/findcustomer/?id=%s&product=%s',
            $this->di->config['base_url'],
            $this->sid,
            $this->pid
        );
    }

    public function getMethod(): string
    {
        return 'GET';
    }
}
