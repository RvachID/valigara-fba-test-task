<?php

namespace App\Data;

class Buyer implements BuyerInterface
{
    private array $data = [];

    public function __construct(int $id)
    {
        $file = __DIR__ . '/../../mock/buyer.' . $id . '.json';

        if (!file_exists($file)) {
            throw new \RuntimeException("Buyer JSON not found: " . $file);
        }

        $json = file_get_contents($file);
        $data = json_decode($json, true);

        if (!is_array($data)) {
            throw new \RuntimeException("Invalid buyer JSON: " . $file);
        }

        $this->data = $data;
    }

    // ArrayAccess methods (обязаны быть, т.к. BuyerInterface extends ArrayAccess)
    public function offsetExists($offset): bool
    {
        return isset($this->data[$offset]);
    }

    public function offsetGet($offset)
    {
        return $this->data[$offset] ?? null;
    }

    public function offsetSet($offset, $value): void
    {
        $this->data[$offset] = $value;
    }

    public function offsetUnset($offset): void
    {
        unset($this->data[$offset]);
    }
}
