<?php

namespace App\Service;

use App\ShippingServiceInterface;
use App\Data\AbstractOrder;
use App\Data\BuyerInterface;

/**
 * Реализация сервиса доставки через Amazon FBA.
 */
class AmazonFbaShippingService implements ShippingServiceInterface
{
    /**
     * @var AmazonFbaClientInterface
     */
    private AmazonFbaClientInterface $client;

    public function __construct(AmazonFbaClientInterface $client)
    {
        $this->client = $client;
    }

    /**
     * @inheritDoc
     */
    public function ship(AbstractOrder $order, BuyerInterface $buyer): string
    {

        if ($order->data === null) {
            $order->load();
        }

        if ($order->data === null) {
            throw new \RuntimeException('Order data is empty after load().');
        }

        $payload = [
            'order_id'    => $order->getOrderId(),
            'order_data'  => $order->data,
            'buyer'       => [
                'name'         => $buyer['name'] ?? null,
                'email'        => $buyer['email'] ?? null,
                'country_code' => $buyer['country_code'] ?? null,
                'address'      => $buyer['address'] ?? null,
            ],
        ];

        $response = $this->client->createFulfillmentOrder($payload);

        if (!isset($response['tracking_number']) || !$response['tracking_number']) {
            throw new \RuntimeException('Amazon FBA did not return tracking number.');
        }

        return (string) $response['tracking_number'];
    }
}
