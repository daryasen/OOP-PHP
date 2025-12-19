<?php
/**
 * Товар категории Электроника
 */
require_once __DIR__ . '/Product.php';

class ElectronicProduct extends Product {
    protected float $taxPercent = 10.0;

    /**
     * Расчёт цены с налогом/наценкой
     */
    public function calculatePrice(): float {
        return $this->price * (1 + $this->taxPercent / 100);
    }

    /**
     * Категория товара
     */
    public function getCategory(): string {
        return 'Электроника';
    }

    /**
     * Пример final метода
     */
    public final function getSkuPrefix(): string {
        return 'EL';
    }
}

