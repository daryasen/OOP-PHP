<?php
/**
 * Простой трейт логирования
 */
trait LoggerTrait {
    /**
     * Вывести сообщение лога
     */
    protected function log(string $message): void {
        echo "[ЛОГ] {$message}\n";
    }
}

