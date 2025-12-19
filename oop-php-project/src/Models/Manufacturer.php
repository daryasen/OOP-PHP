<?php
/**
 * Производитель товара
 */
class Manufacturer {
    protected string $name;

    /**
     * Конструктор производителя с валидацией
     */
    public function __construct(string $name) {
        $this->setName($name);
    }

    /**
     * Получить название производителя
     */
    public function getName(): string {
        return $this->name;
    }

    /**
     * Установить название производителя
     */
    public function setName(string $name): void {
        if (trim($name) === '') {
            throw new InvalidArgumentException("Название производителя не может быть пустым");
        }
        $this->name = $name;
    }

    /**
     * Текстовое представление производителя
     */
    public function __toString(): string {
        return $this->name;
    }

    /**
     * Магический метод клонирования
     */
    public function __clone(): void {
    }
}

