<?php
namespace Infrastructure\Helpers;

class IdGenerator {
    public static function generate(string $prefix): string {
        return $prefix . time() . rand(1000, 9999);
    }

    public static function generateUnique(string $prefix, callable $existsCallback): string {
        $id = self::generate($prefix);
        $attempts = 0;
        while ($existsCallback($id) && $attempts < 10) {
            $id = self::generate($prefix);
            $attempts++;
        }
        return $id;
    }
}

