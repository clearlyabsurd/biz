<?php

namespace src\Common;

use \GuzzleHttp\Client as HttpClient;
use \GuzzleHttp\Cookie\CookieJar;
use src\Common\Helper\Logger;

abstract class AbstractRequest
{
    /* @param Di $di */
    public $di;

    /* @param string $id */
    public $id;

    /* @param int $pid */
    public $pid;

    /* @param int $sid */
    public $sid;

    public function __construct(Di $di, string $id = null)
    {
        $this->di = $di;
        if ($id) {
            if (preg_match('/\d+_\d+/', $id) === false) {
                throw new \Exception();
            }

            $this->id = $id ?? null;
            $ex = explode('_', $id);
            $this->pid = (int) ($ex[1] ?? 0);
            $this->sid = (int) ($ex[0] ?? 0);
        }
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

        Logger::log('SENDRESPONSE: data: ' . (string) ($response->getBody() ?? 'Null'));

        return (string) ($response->getBody() ?? 'Null');
    }

    public function getMethod(): string
    {
        return 'POST';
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