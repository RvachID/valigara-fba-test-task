<?php

use PHPUnit\Framework\TestCase;
use App\Data\Order;

class OrderTest extends TestCase
{
    public function testOrderLoadsDataFromJson(): void
    {
        $order = new Order(16400);

        $this->assertNull($order->data);

        $order->load();

        $this->assertIsArray($order->data);
        $this->assertNotEmpty($order->data);
    }

    public function testOrderThrowsExceptionWhenFileNotFound(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessageMatches('/Order JSON not found/');

        $order = new Order(999999);
        $order->load();
    }
}
