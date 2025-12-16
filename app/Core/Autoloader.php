<?php
namespace App\Core;

class Autoloader {
    public static function register() {
        spl_autoload_register([__CLASS__, 'autoload']);
    }

    public static function autoload($class) {
        $class = str_replace('\\', '/', $class);
        $file = __DIR__ . '/../' . $class . '.php';
        if (file_exists($file)) {
            require $file;
        }
    }
}