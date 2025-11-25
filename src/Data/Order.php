<?php

namespace App\Data;

class Order extends AbstractOrder
{
    protected function loadOrderData(int $id): array
    {
        $file = __DIR__ . '/../../mock/order.' . $id . '.json';

        if (!file_exists($file)) {
            throw new \RuntimeException("Order JSON not found: " . $file);
        }

        $json = file_get_contents($file);
        $data = json_decode($json, true);

        if (!is_array($data)) {
            throw new \RuntimeException("Invalid order JSON format: " . $file);
        }

        return $data;
    }
}
