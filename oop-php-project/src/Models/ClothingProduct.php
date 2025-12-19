<?php
/**
 * Товар категории Одежда
 */
require_once __DIR__ . '/Product.php';

class ClothingProduct extends Product {
    protected float $markupPercent = 5.0;

    /**
     * Расчёт цены с наценкой
     */
    public function calculatePrice(): float {
        return $this->price * (1 + $this->markupPercent / 100);
    }

    /**
     * Категория товара
     */
    public function getCategory(): string {
        return 'Одежда';
    }
}

