<?php

use src\Common\Helper\Logger;

$data = $data ?? [];
$config = self::getConfig();

echo '<table border="0" cellpadding="1" cellspacing="1" style="width:70%;">
    <tbody>
        <tr bgcolor="green" style="border: 1px solid green; color: white; margin: 5px 5px">
            <td>product</td>
            <td></td>
            <td>city</td>
            <td>company</td>
            <td>count</td>
            <td>quality</td>
            <td>price</td>
            <td width="200px"></td>
        </tr>
';

if (empty($data)) {
    echo '<p>Не удалось загрузить данные.</p>';
}
Logger::log('board...');

foreach ($data as $key => $item) {
    $id = \src\Common\AbstractProcessor::separateId($key);
    $store = $config['stores'][$item['sid']];
    $hasProfit = false;

    if (empty($item['customers'])) {
        echo '<p>Нет покупателей.</p>';
        continue;
    }

    if ($config['platform']['return_profit_only']
        && $item['customers'][0]['price'] < $item['vendors'][0]['price']
    ) {
        // Не выводить потенциально не профитные товары
        // (минимальная цена выше закупочной)
        continue;
    }

    foreach ($item['customers'] as $customer) {
        echo sprintf(
            '<tr bgcolor="#7fffd4" style="border: 1px solid green">
            <td><img src="%s">%s</td>
            <td></td>
            <td>%s</td>
            <td>%s (%s) [sid: %s]</td>
            <td align="right">%s</td>
            <td align="right">%s</td>
            <td align="right">%s</td>
            <td align="right"></td>
        </tr>',
            $item['img'],
            $item['name'] . ' [' . $item['pid'] . ']' .  ' my sid: <a target="_blank" href="https://bizmania.ru/units/warehouse/?id=' . $item['sid'] . '&tab=goods"/>' . $item['sid']
            . '</br> | <a target="_blank" href="/src/index.php?type=customer&id=' . $key .'">upd customer</a> '
            . ' | <a target="_blank" href="/src/index.php?type=vendor&id=' . $key .'">upd vendor</a>',
            $store['city'],
            $customer['customer'],
            $customer['company'],
            $customer['customer_id'],
            $customer['count'],
            $customer['quality'],
            $customer['price'],
        );

        $customerPrice = $customer['price'];
        $customerQ = $customer['quality'];
        // Вывод только одного покупателя
        break;
    }

    foreach ($item['vendors'] as $vendor) {
        $hasProfit = false;
        // Не выводить товары, дороже и хуже запрошенных
        if (
            $config['vendor']['skip_worse_products']
            && $customerPrice <= $vendor['price']
            && $customerQ >= $vendor['quality']
        ) {
            continue;
        }

        if ($customerPrice > $vendor['price'] && $customerQ < $vendor['quality']) {
            // Готовые сделки
            $hasProfit = true;
            $markStr = '<tr bgcolor="yellow" style="color: #000; border: 1px solid green">';
        } elseif ($customerPrice > $vendor['price']) {
            // Дешевые товары, с худшим качеством
            $markStr = '<tr bgcolor="#ffb6c1" style="color: #000; border: 1px solid green">';
        } else {
            // Дорогие товары с лучшим качеством
            $markStr = '<tr bgcolor="#f0ffff" style="border: 1px solid green;">';
        }

        $goodPrice = '';
        if ($customerPrice > ($vendor['price'] * (($config['vendor']['marked_price_less_over'] +100)/100))) {
            $goodPrice = '<img src="/img/attention.png" width="25px">';
        }

//        if ($hasProfit) {
            $dealLink = sprintf(
                '%sindex.php?type=trader&pid=%s&sid=%s&
v_sid=%s&v_count=%s&v_q=%s&v_price=%s&c_sid=%s&c_count=%s&c_q=%s&c_price=%s',
                $config['platform']['index_root'],
                $item['pid'],
                $item['sid'],
                $vendor['customer_id'],
                $vendor['count'],
                $vendor['quality'],
                $vendor['price'],
                $customer['customer_id'],
                $customer['count'],
                $customer['quality'],
                $customer['price'],
            );
            $dealStr = '<form action="' . $dealLink . '" method="post">';
            $dealStr .= '<input name="count" size="3" /> шт. x  
<input name="i" value="1" size="1" maxlength="2" width="20px" />
<input type="submit" value="Go" />';
            $dealStr .= '</form>';
//        }

        echo sprintf(
            '%s
        <td align="right">%s д.</td>
        <td></td>
        <td>%s</td>
        <td>%s (%s) [sid: %s]</td>
        <td align="right">%s</td>
        <td align="right">%s</td>
        <td align="right">%s</td>
        <td align="left" valign="middle" style="width: 25px; padding-top: 1px;">%s</td>
    </tr>',
            $markStr,
            $vendor['delivery'],
            $store['city'],
            $vendor['customer'],
            $vendor['company'],
            $vendor['customer_id'] ?? '--',
            $vendor['count'],
            $vendor['quality'],
            $vendor['price'],
//            $dealStr
            ($hasProfit ? $dealStr : '')
        );

    }
}

echo '</tbody></table>';

echo '<pre>';