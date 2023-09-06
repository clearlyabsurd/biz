<?php

namespace src\Common;

use src\Common\Helper\FileKeeper;

abstract class AbstractProcessor
{
    /* @param Di $di */
    public $di;

    /* @param ?string $id */
    public $id;

    /* @param ?int $pid */
    public $pid;

    /* @param ?int $sid */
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

    abstract public function process();

    public function getCustomersAndVendorsData(): array
    {
        $res = [];

        foreach ($this->di->config['storeplaces'] as $key) {
            $customerFile = $_SERVER['DOCUMENT_ROOT'] . $this->di->config['customer']['temp_dir'] . $key . '.json';
            $vendorFile = $_SERVER['DOCUMENT_ROOT'] . $this->di->config['vendor']['temp_dir'] . $key . '.json';

            if (file_exists($customerFile) && file_exists($vendorFile)) {
                $customers = FileKeeper::loadResponse($customerFile);
                $vendors = FileKeeper::loadResponse($vendorFile);

                if (!empty($customers) && !empty($vendors)) {
                    $id = self::separateId($key);
                    $res[$key] = [
                        'id' => $key,
                        'pid' => $id['pid'],
                        'sid' => $id['sid'],
                        "name" => $this->di->config['products'][$id['pid']]['name'],
                        "customer_file" => $customerFile,
                        "vendor_file" => $vendorFile,
                        "img" => $this->getImgLink($this->di->config['products'][$id['pid']]['img'] ?? ''),
                        "customers" => $customers,
                        "vendors" => $vendors,
                    ];
                }
            }
        }

        return $res;
    }

    public static function separateId(string $id): array
    {
        $ex = explode('_', $id);
        return [
            'id' => $id,
            'pid' => (int) ($ex[1] ?? 0),
            'sid' => (int) ($ex[0] ?? 0),
        ];
    }

    protected function getCurrentProductId(string $type = 'customer'): array
    {
        $config = $this->di->config;

        if ($this->id) {
            $productIdFile = $_SERVER['DOCUMENT_ROOT'] . $config[$type]['temp_dir'] . $this->id . '.json';

            return array_merge(
                ['file' => $productIdFile,],
                self::separateId($this->id)
            );
        }

        foreach ($this->di->config['storeplaces'] as $key) {
            $productIdFile = $_SERVER['DOCUMENT_ROOT'] . $config[$type]['temp_dir'] . $key . '.json';

            if (
                !file_exists($productIdFile)
                || (time() - filemtime($productIdFile) >= $config['platform']['life_time_temp_file'])
            ) {
                return array_merge(
                    ['file' => $productIdFile,],
                    self::separateId($key)
                );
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
}
