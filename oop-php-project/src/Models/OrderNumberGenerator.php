<?php
/**
 * Финальный класс генерации номера заказа
 */
final class OrderNumberGenerator {
    /**
     * Сгенерировать простой номер заказа
     */
    public function next(): string {
        return 'ORD-' . date('Ymd-His') . '-' . substr(uniqid('', true), -6);
    }
}

