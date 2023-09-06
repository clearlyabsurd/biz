<?php

namespace src\Processing\Comparer;

use src\Common\AbstractRequest;

class Request extends AbstractRequest
{
    public function getUrl(): string
    {
        return sprintf(
            '%s/units/vendor/findcustomer/?id=%s&product=%s',
            $this->di->config['base_url'],
            $this->di->config['products'][$this->pid]['sid'],
            $this->pid
        );
    }
}
