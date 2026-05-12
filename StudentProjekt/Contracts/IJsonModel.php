<?php
namespace Contracts;

interface IJsonModel {
    public function spremi(): void;
    public static function dohvatiSve(): array;
    public static function getNextId(): int;
    public static function obrisi(int $id): void;
}
