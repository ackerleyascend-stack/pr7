<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=utf-8');

class BaseModel
{
    protected static string $table = 'base';

    public static function getTable(): string { return static::$table; }

    public static function getTableSelf(): string { return self::$table; }
}

class User extends BaseModel
{
    protected static string $table = 'users';
}

class Order extends BaseModel
{
    protected static string $table = 'orders';
}

echo 'static:: User: ' . User::getTable() . ', Order: ' . Order::getTable() . '<br>';
echo 'self:: User: ' . User::getTableSelf() . ', Order: ' . Order::getTableSelf() . '<br>';
