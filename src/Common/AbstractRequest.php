<?php

namespace src\Common;

use \GuzzleHttp\Client as HttpClient;
use \GuzzleHttp\Cookie\CookieJar;
use src\Common\Helper\Logger;

abstract class AbstractRequest
{
    /* @param Di $di */
    public $di;

    /* @param int $pid */
    public $pid;

    public function __construct(Di $di, int $pid)
    {
        $this->di = $di;
        $this->pid = $pid;
    }

    public function send(): string
    {
        Logger::log('Request >> ' . $this->getUrl());
        $client = new HttpClient();

        $response = $client->request(
            $this->getMethod(),
            $this->getUrl(),
            $this->getRequestOptions()
        );

        return (string) ($response->getBody() ?? 'Null');
    }

    public function getMethod(): string
    {
        return 'GET';
    }

    public function getRequestOptions(): array
    {
        return array_merge(
            [
                'verify' => false,
                'cookies' => $this->getCookies(),
            ],
            $this->getOptions()
        );
    }

    public function getOptions(): array
    {
        return [];
    }

    public function getCookies(): CookieJar
    {
        return CookieJar::fromArray(
            [
                'uid' => $this->di->config['cookie']['uid'],
                'atoken' => $this->di->config['cookie']['atoken'],
            ],
            $this->di->config['domain']
        );
    }

    abstract public function getUrl(): string;


}