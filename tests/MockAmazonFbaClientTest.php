<?php

use PHPUnit\Framework\TestCase;
use App\Service\MockAmazonFbaClient;

class MockAmazonFbaClientTest extends TestCase
{
    public function testClientReturnsTrackingNumber(): void
    {
        $client = new MockAmazonFbaClient();

        $response = $client->createFulfillmentOrder(['order_id' => 16400]);

        $this->assertIsArray($response);
        $this->assertArrayHasKey('tracking_number', $response);
        $this->assertStringContainsString('FBA-16400', $response['tracking_number']);
    }
}
