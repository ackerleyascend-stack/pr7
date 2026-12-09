<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=utf-8');

class Product
{
    private static int $total = 0;

    public function __construct()
    {
        self::$total++;
    }

    public static function getTotal(): int
    {
        return self::$total;
    }
}

$products = [];
for ($i = 0; $i < 5; $i++) {
    $products[] = new Product();
}

echo 'Товаров до unset(): ' . Product::getTotal() . '<br>';
unset($products[0]);
echo 'Товаров после unset(): ' . Product::getTotal() . '<br>';
