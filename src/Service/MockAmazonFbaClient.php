<?php

namespace App\Service;

/**
 * Заглушка клиента Amazon FBA.
 * Имитация вызова удалённого API без реального HTTP.
 */
class MockAmazonFbaClient implements AmazonFbaClientInterface
{
    public function createFulfillmentOrder(array $payload): array
    {

        $orderId = isset($payload['order_id']) ? (int)$payload['order_id'] : 0;

        return [
            'tracking_number' => 'FBA-' . $orderId . '-' . random_int(100000, 999999),
            'status' => 'CREATED',
        ];
    }
}
