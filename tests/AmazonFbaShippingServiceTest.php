<?php

use PHPUnit\Framework\TestCase;
use App\Data\Order;
use App\Data\Buyer;
use App\Service\MockAmazonFbaClient;
use App\Service\AmazonFbaShippingService;
use App\Service\AmazonFbaClientInterface;

class AmazonFbaShippingServiceTest extends TestCase
{
    public function testShipReturnsTrackingNumber(): void
    {
        $order  = new Order(16400);
        $buyer  = new Buyer(29664);
        $client = new MockAmazonFbaClient();

        $service = new AmazonFbaShippingService($client);

        $tracking = $service->ship($order, $buyer);

        $this->assertIsString($tracking);
        $this->assertStringContainsString('FBA-16400', $tracking);
    }

    public function testShipThrowsExceptionWhenNoTrackingNumberReturned(): void
    {
        $order = new Order(16400);
        $buyer = new Buyer(29664);

        $brokenClient = new class implements AmazonFbaClientInterface {
            public function createFulfillmentOrder(array $payload): array
            {
                return [
                    'status' => 'CREATED',

                ];
            }
        };

        $service = new AmazonFbaShippingService($brokenClgit statusient);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessageMatches('/did not return tracking number/');

        $service->ship($order, $buyer);
    }
}
