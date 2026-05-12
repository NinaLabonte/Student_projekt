<?php
namespace Core;

abstract class JsonModelBase {
    protected static string $storagePath = 'storage/';

    protected static function ucitajIzJsona(string $filename): array {
        $path = self::$storagePath . $filename;
        if (!file_exists($path)) {
            return [];
        }
        $data = file_get_contents($path);
        return json_decode($data, true) ?? [];
    }

    protected static function zapisiUJson(string $filename, array $data): void {
        if (!is_dir(self::$storagePath)) {
            mkdir(self::$storagePath, 0777, true);
        }
        file_put_contents(
            self::$storagePath . $filename, 
            json_encode($data, JSON_PRETTY_PRINT)
        );
    }
}
