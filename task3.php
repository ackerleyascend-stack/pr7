<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=utf-8');

class Config
{
    private static array $settings = [];

    public static function set(string $key, mixed $value): void { self::$settings[$key] = $value; }

    public static function get(string $key, mixed $default = null): mixed
    {
        return array_key_exists($key, self::$settings) ? self::$settings[$key] : $default;
    }

    public static function all(): array { return self::$settings; }

    public static function remove(string $key): void { unset(self::$settings[$key]); }
}

Config::set('app_name', 'Shop');
Config::set('language', 'ru');
Config::set('debug', true);
Config::set('per_page', 20);

echo 'language: ' . Config::get('language') . '<br>';
echo 'theme: ' . Config::get('theme', 'light') . '<br>';
echo '<pre>' . print_r(Config::all(), true) . '</pre>';

Config::remove('debug');
echo 'После remove(debug):<pre>' . print_r(Config::all(), true) . '</pre>';
