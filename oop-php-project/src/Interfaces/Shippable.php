<?php
/**
 * Интерфейс доставки товара
 */
interface Shippable {
    /**
     * Получить вес товара в кг
     */
    public function getWeight(): float;

    /**
     * Получить габариты товара (в см) как ассоциативный массив
     */
    public function getDimensions(): array;
}

