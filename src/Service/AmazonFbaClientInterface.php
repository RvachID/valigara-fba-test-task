<?php

namespace App\Service;

/**
 * Клиент Amazon FBA (SP-API).
 */
interface AmazonFbaClientInterface
{
    /**
     * Создаёт заказ на фулфилмент и возвращает ответ API.
     *
     * @param array $payload Данные заказа и покупателя, подготовленные сервисом.
     * @return array Ассоциативный массив ответа (в т.ч. tracking_number).
     */
    public function createFulfillmentOrder(array $payload): array;
}
