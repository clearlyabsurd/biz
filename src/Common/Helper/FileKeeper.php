<?php

namespace src\Common\Helper;

class FileKeeper
{
    public static function saveResponse(array $data, string $type = 'customer'): void
    {
        Logger::log('FileKeeper:: save to file ' . $data['file']);

        file_put_contents(
            $data['file'],
            json_encode($data['response'] ?? '{}', JSON_UNESCAPED_UNICODE)
        );
    }

    public static function loadResponse(string $file)
    {
        $raw = file_get_contents($file);
        $data = json_decode($raw, true);

        if (is_array($data) && !empty($data)) {
            return $data;
        }

        return [];
    }

    public static function deleteResponse(int $pid, string $type = 'customer')
    {

    }


}
