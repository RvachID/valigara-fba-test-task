<?php

use App\Data\Order;
use App\Data\Buyer;
use App\Service\MockAmazonFbaClient;
use App\Service\AmazonFbaShippingService;

require __DIR__ . '/vendor/autoload.php';

$orderId = 16400;
$buyerId = 29664;

try {
    $order = new Order($orderId);
    $buyer = new Buyer($buyerId);

    $client = new MockAmazonFbaClient();
    $service = new AmazonFbaShippingService($client);

    $trackingNumber = $service->ship($order, $buyer);

    echo '<h1>Test Amazon FBA Shipping Service</h1>';
    echo '<p>Order ID: ' . htmlspecialchars((string)$orderId, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<p>Buyer ID: ' . htmlspecialchars((string)$buyerId, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<p><strong>Tracking number:</strong> ' .
        htmlspecialchars($trackingNumber, ENT_QUOTES, 'UTF-8') . '</p>';
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Error</h1>';
    echo '<pre>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
}
