<?php
/**
 * Простой трейт валидации
 */
trait ValidationTrait {
    /**
     * Проверить, что строка не пустая
     */
    protected function assertNonEmpty(string $value, string $field): void {
        if (trim($value) === '') {
            throw new InvalidArgumentException("Поле '{$field}' не может быть пустым");
        }
    }

    /**
     * Проверить, что число положительное
     */
    protected function assertPositive(float $value, string $field): void {
        if ($value <= 0) {
            throw new InvalidArgumentException("Поле '{$field}' должно быть положительным");
        }
    }

    /**
     * Проверить корректность процента (0–100)
     */
    protected function assertPercent(float $percent): void {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Процент должен быть в диапазоне 0–100");
        }
    }
}

