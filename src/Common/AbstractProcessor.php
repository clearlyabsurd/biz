<?php

namespace src\Common;

use src\Common\Helper\FileKeeper;

abstract class AbstractProcessor
{
    /* @param Di $di */
    public $di;

    /* @param ?int $pid */
    public $pid;

    public function __construct(Di $di, int $pid = null)
    {
        $this->di = $di;
        $this->pid = $pid ?? null;
    }

    abstract public function process();

    protected function getCurrentProductId(string $type = 'customer'): array
    {
        $config = $this->di->config;

        if ($this->pid) {
            $productIdFile = $_SERVER['DOCUMENT_ROOT'] . $config[$type]['temp_dir'] . $this->pid . '.json';

            return [
                'file' => $productIdFile,
                'pid' => (int) $this->pid,
            ];
        }

        foreach ($this->di->config['products'] as $key => $value) {
            $productIdFile = $_SERVER['DOCUMENT_ROOT'] . $config[$type]['temp_dir'] . $key . '.json';

            if (
                !file_exists($productIdFile)
                || (time() - filemtime($productIdFile) >= $config['platform']['life_time_temp_file'])
            ) {
                return [
                    'file' => $productIdFile,
                    'pid' => (int) $key,
                ];
            }
        }

        return [];
    }

    protected function getImgLink(string $img = ''): string
    {
        if (!empty($img)) {
            return $this->di->config['platform']['img_dir'] . $img;
        }

        return '';
    }

    public function getCustomersAndVendorsData(): array
    {
        $res = [];

        foreach ($this->di->config['products'] as $key => $value) {
            $customerFile = $_SERVER['DOCUMENT_ROOT'] . $this->di->config['customer']['temp_dir'] . $key . '.json';
            $vendorFile = $_SERVER['DOCUMENT_ROOT'] . $this->di->config['vendor']['temp_dir'] . $key . '.json';

            if (file_exists($customerFile) && file_exists($vendorFile)) {
                $customers = FileKeeper::loadResponse($customerFile);
                $vendors = FileKeeper::loadResponse($vendorFile);

                if (!empty($customers) && !empty($vendors)) {
                    $res[$key] = [
                        'pid' => (int)$key,
                        "name" => $value['name'],
                        "customer_file" => $customerFile,
                        "vendor_file" => $vendorFile,
                        "img" => $this->getImgLink($value['img'] ?? ''),
                        "customers" => $customers,
                        "vendors" => $vendors,
                    ];
                }
            }
        }

        return $res;
    }
}
