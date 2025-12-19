<?php
/**
 * Интерфейс скидок для товара
 */
interface Discountable {
    /**
     * Применить скидку в процентах (0–100)
     */
    public function applyDiscount(float $percent): void;
}

