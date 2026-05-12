<?php
namespace Models;

use Core\JsonModelBase;
use Contracts\IJsonModel;
use Exceptions\ValidationException;

class Smjer extends JsonModelBase implements IJsonModel {
    private int $id;
    private string $naziv;
    private int $trajanjeGodina;
    private bool $aktivan;

    public function __construct(string $naziv, int $trajanjeGodina, bool $aktivan, ?int $id = null) {
        $this->setNaziv($naziv);
        $this->setTrajanjeGodina($trajanjeGodina);
        $this->aktivan = $aktivan;
        $this->id = $id ?? self::getNextId();
    }

   

    public function getId(): int { return $this->id; }

    public function setNaziv(string $naziv): void {
        if (empty($naziv) || strlen($naziv) < 3) {
            throw new ValidationException("Naziv smjera mora imati barem 3 znaka.");
        }
        $this->naziv = $naziv;
    }

    public function setTrajanjeGodina(int $trajanje): void {
        if ($trajanje <= 0 || $trajanje > 5) {
            throw new ValidationException("Trajanje mora biti između 1 i 5 godina.");
        }
        $this->trajanjeGodina = $trajanje;
    }

    public function jeAktivan(): bool {
        return $this->aktivan;
    }

    public function getNaziv(): string {
        return $this->naziv;
    }



    public static function getNextId(): int {
        $svi = self::dohvatiSve();
        if (empty($svi)) return 1;
        $ids = array_column($svi, 'id');
        return max($ids) + 1;
    }

    public function spremi(): void {
        $svi = self::dohvatiSve();
        $svi[] = [
            'id' => $this->id,
            'naziv' => $this->naziv,
            'trajanjeGodina' => $this->trajanjeGodina,
            'aktivan' => $this->aktivan
        ];
        self::zapisiUJson('smjerovi.json', $svi);
    }

    public static function dohvatiSve(): array {
        return self::ucitajIzJsona('smjerovi.json');
    }

    public static function pronadiPoId(int $id): ?self {
        foreach (self::dohvatiSve() as $podaci) {
            if ($podaci['id'] === $id) {
                return new self($podaci['naziv'], $podaci['trajanjeGodina'], $podaci['aktivan'], $podaci['id']);
            }
        }
        return null;
    }

    public static function obrisi(int $id): void {
        $svi = self::dohvatiSve();
        $filtrirano = array_filter($svi, fn($s) => $s['id'] !== $id);
        self::zapisiUJson('smjerovi.json', array_values($filtrirano));
    }
}
