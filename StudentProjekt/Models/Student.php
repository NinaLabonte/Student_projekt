<?php
namespace Models;

use Core\JsonModelBase;
use Contracts\IJsonModel;
use Exceptions\ValidationException;
use Exceptions\SmjerException;

class Student extends JsonModelBase implements IJsonModel {
    private int $id;
    private string $ime;
    private string $prezime;
    private string $jmbag;
    private int $godinaStudija;
    private float $prosjek;
    private Smjer $smjer; 
       public function __construct(
        string $ime, 
        string $prezime, 
        string $jmbag, 
        int $godina, 
        float $prosjek, 
        Smjer $smjer, 
        ?int $id = null
    ) {
      
        if ($id === null) {
            if (!$smjer->jeAktivan()) {
                throw new SmjerException("Ne možete upisati neaktivan smjer: " . $smjer->getNaziv());
            }

            
            if (!$smjer->jeAktivan()) {
                throw new SmjerException("Ne možete upisati neaktivan smjer: " . $smjer->getNaziv());
            }

            $nazivSmjera = $smjer->getNaziv();

          
            if (($nazivSmjera === "Latinski" || $nazivSmjera === "Engleski") && $godina < 2) {
                throw new SmjerException("Student mora biti najmanje 2. godina za upis na " . $nazivSmjera);
            }

            
            $teskiPredmeti = ["Anatomija", "Kirurgija", "Biologija"];
            if (in_array($nazivSmjera, $teskiPredmeti) && $godina < 3) {
                throw new SmjerException("Student mora biti najmanje 3. godina za upis na " . $nazivSmjera);
            }
        }

        $this->setIme($ime);
        $this->setPrezime($prezime);
        $this->setJmbag($jmbag);
        $this->setGodinaStudija($godina);
        $this->setProsjek($prosjek);
        $this->smjer = $smjer;
        $this->id = $id ?? self::getNextId();
    }


    

    public function setIme(string $ime): void {
        if (empty($ime) || strlen($ime) < 2) {
            throw new ValidationException("Ime mora imati barem 2 znaka.");
        }
       
        $prvoSlovo = mb_substr($ime, 0, 1);
        if ($prvoSlovo !== mb_strtoupper($prvoSlovo)) {
            throw new ValidationException("Ime mora počinjati velikim slovom.");
        }
        $this->ime = $ime;
    }

    public function setPrezime(string $prezime): void {
        if (empty($prezime) || strlen($prezime) < 2) {
            throw new ValidationException("Prezime mora imati barem 2 znaka.");
        }
        $prvoSlovo = mb_substr($prezime, 0, 1);
        if ($prvoSlovo !== mb_strtoupper($prvoSlovo)) {
            throw new ValidationException("Prezime mora počinjati velikim slovom.");
        }
        $this->prezime = $prezime;
    }

    public function setJmbag(string $jmbag): void {
        if (strlen($jmbag) !== 10) {
            throw new ValidationException("JMBAG mora imati točno 10 znakova.");
        }
        $this->jmbag = $jmbag;
    }

    public function setGodinaStudija(int $godina): void {
        if ($godina < 1 || $godina > 5) {
            throw new ValidationException("Godina studija mora biti između 1 i 5.");
        }
        $this->godinaStudija = $godina;
    }

    public function setProsjek(float $prosjek): void {
        if ($prosjek < 1.0 || $prosjek > 5.0) {
            throw new ValidationException("Prosjek mora biti između 1.0 i 5.0.");
        }
        $this->prosjek = $prosjek;
    }

    public function getJmbag(): string { return $this->jmbag; }
    public function getGodinaStudija(): int { return $this->godinaStudija; }
    public function getProsjek(): float { return $this->prosjek; }
    public function getSmjer(): Smjer { return $this->smjer; }



    public function getPunoIme(): string {
        return $this->ime . " " . $this->prezime;
    }

    public function jeOdlikas(): bool {
        return $this->prosjek >= 4.5;
    }



    public function spremi(): void {
        $svi = self::dohvatiSve();
        $svi[] = [
            'id' => $this->id,
            'ime' => $this->ime,
            'prezime' => $this->prezime,
            'jmbag' => $this->jmbag,
            'godinaStudija' => $this->godinaStudija,
            'prosjek' => $this->prosjek,
            'smjer_id' => $this->smjer->getId() 
        ];
        self::zapisiUJson('studenti.json', $svi);
    }

    public static function dohvatiSve(): array {
        return self::ucitajIzJsona('studenti.json');
    }

    public static function getNextId(): int {
        $svi = self::dohvatiSve();
        if (empty($svi)) return 1;
        return max(array_column($svi, 'id')) + 1;
    }

    public static function obrisi(int $id): void {
        $svi = self::dohvatiSve();
        $filtrirano = array_filter($svi, fn($s) => $s['id'] !== $id);
        self::zapisiUJson('studenti.json', array_values($filtrirano));

   

    }

   
    public static function dohvatiStudenteSaSmjerovima(): array {
        $studentiPodaci = self::dohvatiSve();
        $objekti = [];
        foreach ($studentiPodaci as $s) {
            $smjerObj = Smjer::pronadiPoId($s['smjer_id']);
            $objekti[] = new self($s['ime'], $s['prezime'], $s['jmbag'], $s['godinaStudija'], $s['prosjek'], $smjerObj, $s['id']);
        }
        return $objekti;
    }

    
public static function dohvatiOdlikase(): array {
    $svi = self::dohvatiStudenteSaSmjerovima();
    return array_filter($svi, fn($s) => $s->jeOdlikas());
}


public static function brojStudenataPoSmjeru(): array {
    $studenti = self::dohvatiSve();
    $smjerovi = Smjer::dohvatiSve();
    $statistika = [];

    foreach ($smjerovi as $smjer) {
        $brojac = 0;
        foreach ($studenti as $student) {
            if ($student['smjer_id'] == $smjer['id']) {
                $brojac++;
            }
        }
        $statistika[$smjer['naziv']] = $brojac;
    }
    return $statistika;
}

}


