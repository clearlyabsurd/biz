<?php

namespace src\Processing\Customer;

use src\Common\AbstractResponse;

class Response extends AbstractResponse
{
    public function prepareData(): array
    {
        preg_match_all($this->di->config['customer']['pattern_customer'], $this->raw, $customers);
        preg_match_all($this->di->config['customer']['pattern_company'], $this->raw, $company);
        preg_match_all($this->di->config['customer']['pattern_customer_id'], $this->raw, $customersId);
        preg_match_all($this->di->config['customer']['pattern_city'], $this->raw, $city);
        preg_match_all($this->di->config['customer']['pattern_count'], $this->raw, $count);
        preg_match_all($this->di->config['customer']['pattern_quality'], $this->raw, $quality);
        preg_match_all($this->di->config['customer']['pattern_price'], $this->raw, $price);

//         validate data

        $result = [];

        for ($i = 0; $i < count($customers[1]); $i++) {
            $priceItem = self::preparePrice($price[1][$i]);

            if ($priceItem > 0) {
                $result[] = [
                    'customer' => $customers[1][$i],
                    'customer_id' => $customersId[1][$i],
                    'company' => $company[1][$i],
                    'city' => $city[1][$i],
                    'count' => (int) preg_replace('/\D/','', $count[1][$i]),
                    'quality' => (float) trim($quality[1][$i]),
                    'price' => $priceItem,
            ];
            }
        }

        return $result;
    }
}
