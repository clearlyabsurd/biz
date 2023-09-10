<?php

namespace src\Processing\Vendor;

use src\Common\AbstractResponse;

class Response extends AbstractResponse
{
    public function prepareData(): array
    {
        preg_match_all($this->di->config['vendor']['pattern_customer'], $this->raw, $customers);
        preg_match_all($this->di->config['vendor']['pattern_customer_id'], $this->raw, $customersId);
        preg_match_all($this->di->config['vendor']['pattern_company'], $this->raw, $company);
        preg_match_all($this->di->config['vendor']['pattern_city'], $this->raw, $city);
        preg_match_all($this->di->config['vendor']['pattern_count'], $this->raw, $count);
        preg_match_all($this->di->config['vendor']['pattern_quality'], $this->raw, $quality);
        preg_match_all($this->di->config['vendor']['pattern_delivery'], $this->raw, $delivery);
        preg_match_all($this->di->config['vendor']['pattern_price'], $this->raw, $price);

//         validate data

        $result = [];

        for ($i = 0; $i < count($customers[1]); $i++) {
            $deliveryItem = (int) (trim($delivery[1][$i] ?? 0));

            if ($deliveryItem <= 0) {
                $result[] = [
                    'customer' => $customers[1][$i],
                    'customer_id' => $customersId[1][$i],
                    'company' => $company[1][$i] ?? '',
                    'city' => $city[1][$i] ?? '',
                    'count' => (int) preg_replace('/\D/','', $count[1][$i]),
                    'quality' => (float) trim($quality[1][$i]),
                    'delivery' => $deliveryItem,
                    'price' => self::preparePrice($price[1][$i]),
            ];
            }
        }

        return $result;
    }

    public function getPages(): int
    {
        preg_match_all($this->di->config['vendor']['pattern_page_all'], $this->raw, $pages);

        if (!empty($pages[1][0])) {
            return (int) $pages[1][0];
        }

        return 1;
    }
}
