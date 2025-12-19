<?php
/**
 * Абстрактный товар
 */
require_once __DIR__ . '/../Interfaces/Shippable.php';
require_once __DIR__ . '/../Interfaces/Discountable.php';
require_once __DIR__ . '/../Traits/LoggerTrait.php';
require_once __DIR__ . '/../Traits/ValidationTrait.php';

abstract class Product implements Shippable, Discountable {
    use LoggerTrait, ValidationTrait;

    protected string $id;
    protected string $name;
    protected float $price;
    protected DateTimeImmutable $createdAt;
    protected Manufacturer $manufacturer;
    protected float $weight;
    protected array $dimensions;

    /**
     * Конструктор товара с базовой валидацией
     */
    public function __construct(string $name, float $price, Manufacturer $manufacturer, float $weight, array $dimensions) {
        $this->assertNonEmpty($name, 'name');
        $this->assertPositive($price, 'price');
        $this->assertPositive($weight, 'weight');
        $this->id = uniqid('prod_', true);
        $this->name = $name;
        $this->price = $price;
        $this->manufacturer = $manufacturer;
        $this->weight = $weight;
        $this->dimensions = $dimensions;
        $this->createdAt = new DateTimeImmutable();
        $this->log("Создан товар '{$this->name}' ({$this->getCategory()})");
    }

    /**
     * Деструктор для логирования
     */
    public function __destruct() {
        $this->log("Объект товара '{$this->name}' уничтожен");
    }

    /**
     * Текстовое описание товара
     */
    public function __toString(): string {
        $price = number_format($this->calculatePrice(), 2, ',', ' ');
        return "Товар: {$this->name}, категория: {$this->getCategory()}, цена: {$price}, производитель: {$this->manufacturer}";
    }

    /**
     * Отладочная информация для var_dump
     */
    public function __debugInfo(): array {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => $this->price,
            'category' => $this->getCategory(),
            'manufacturer' => (string)$this->manufacturer,
            'weight' => $this->weight,
            'dimensions' => $this->dimensions,
            'createdAt' => $this->createdAt->format('c'),
        ];
    }

    /**
     * Клонирование с глубоким копированием производителя
     */
    public function __clone(): void {
        $this->id = uniqid('prod_', true);
        $this->createdAt = new DateTimeImmutable();
        $this->manufacturer = clone $this->manufacturer;
        $this->log("Клон создан для товара '{$this->name}'");
    }

    /**
     * Настройка сериализации — сохраняем только безопасные свойства
     */
    public function __sleep(): array {
        return ['id','name','price','manufacturer','weight','dimensions','createdAt'];
    }

    /**
     * Восстановление после unserialize
     */
    public function __wakeup(): void {
        $this->log("Товар '{$this->name}' восстановлен (unserialize)");
    }

    /**
     * Реализация интерфейса доставки
     */
    public function getWeight(): float { return $this->weight; }
    public function getDimensions(): array { return $this->dimensions; }

    /**
     * Реализация интерфейса скидок
     */
    public function applyDiscount(float $percent): void {
        $this->assertPercent($percent);
        $this->price = $this->price * (1 - $percent / 100);
        $this->log("Скидка {$percent}% применена к '{$this->name}'");
    }

    /**
     * Абстрактные методы, обязательные для наследников
     */
    abstract public function calculatePrice(): float;
    abstract public function getCategory(): string;
}

