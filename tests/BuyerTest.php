<?php

use PHPUnit\Framework\TestCase;
use App\Data\Buyer;

class BuyerTest extends TestCase
{
    public function testBuyerProvidesArrayAccess(): void
    {
        $buyer = new Buyer(29664);

        $value = $buyer['id'] ?? $buyer['email'] ?? $buyer['name'] ?? null;

        $this->assertNotNull($value);
    }

    public function testBuyerThrowsExceptionWhenFileNotFound(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessageMatches('/Buyer JSON not found/');

        $buyer = new Buyer(999999);
    }
}
