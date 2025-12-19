<?php
/**
 * Демонстрационный сценарий мини‑проекта ООП (товары интернет‑магазина)
 */
declare(strict_types=1);

/**
 * Простейшая автозагрузка классов из папки src
 */
spl_autoload_register(function (string $class) {
    $base = __DIR__ . '/src/';
    $paths = [
        $base . 'Models/' . $class . '.php',
        $base . 'Interfaces/' . $class . '.php',
        $base . 'Traits/' . $class . '.php',
    ];
    foreach ($paths as $file) {
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

if (PHP_SAPI !== 'cli') {
    echo "<!doctype html><meta charset=\"utf-8\"><pre style=\"white-space:pre-wrap;word-wrap:break-word\">";
}

echo "=== Демонстрация ООП (товары интернет‑магазина) ===\n";

// Производитель
$manufacturer = new Manufacturer('Acme');

// Товары
$electronic = new ElectronicProduct('Ноутбук', 50000, $manufacturer, 2.5, ['w'=>35,'h'=>2,'d'=>25]);
$clothing = new ClothingProduct('Футболка', 1500, $manufacturer, 0.2, ['w'=>30,'h'=>1,'d'=>20]);

// Интерфейсы: скидки и доставка
$clothing->applyDiscount(10);
echo $electronic . "\n";
echo $clothing . "\n";

// __debugInfo
echo "--- __debugInfo для электроники ---\n";
var_dump($electronic);

// Клонирование с глубоким копированием производителя
$clone = clone $electronic;
$manufacturer->setName('Acme Обновлённый');
echo "--- Оригинал после изменения производителя ---\n";
echo $electronic . "\n";
echo "--- Клон (производитель не изменился) ---\n";
echo $clone . "\n";

// Сериализация
$serialized = serialize($clothing);
file_put_contents(__DIR__ . '/store.ser', $serialized);
echo "--- Сериализованная строка ---\n";
echo substr($serialized, 0, 80) . "...\n";

$loaded = file_get_contents(__DIR__ . '/store.ser');
$restored = unserialize($loaded);
echo "--- Восстановленный объект после unserialize ---\n";
echo $restored . "\n";

// final класс
$gen = new OrderNumberGenerator();
echo "Номер заказа: " . $gen->next() . "\n";

// Анонимный класс — генератор тестовых данных
$generator = new class {
    public function makeProducts(int $count): array {
        $m = new Manufacturer('AnonBrand');
        $items = [];
        for ($i=1; $i<=$count; $i++) {
            if ($i % 2 === 0) {
                $items[] = new ClothingProduct("Футболка {$i}", 1000 + $i*10, $m, 0.2, ['w'=>30,'h'=>1,'d'=>20]);
            } else {
                $items[] = new ElectronicProduct("Гаджет {$i}", 3000 + $i*100, $m, 0.5, ['w'=>10,'h'=>2,'d'=>10]);
            }
        }
        return $items;
    }
};

$testProducts = $generator->makeProducts(3);
echo "--- Сгенерировано анонимным классом: " . count($testProducts) . " товара(ов) ---\n";
foreach ($testProducts as $p) {
    echo $p . "\n";
}

if (PHP_SAPI !== 'cli') {
    echo "</pre>";
}
