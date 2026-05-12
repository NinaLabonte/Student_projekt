<?php
require_once 'bootstrap.php';

use Models\Student;
use Models\Smjer;
use Exceptions\ValidationException;
use Exceptions\SmjerException;

$poruka = "";
$tipPoruke = "";
$sviSmjerovi = Smjer::dohvatiSve(); 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
       
        $smjerId = (int)($_POST['smjer_id'] ?? 0);
        $odabraniSmjer = Smjer::pronadiPoId($smjerId);

        if (!$odabraniSmjer) {
            throw new Exception("Odabrani smjer ne postoji.");
        }

        
        $noviStudent = new Student(
            $_POST['ime'] ?? '',
            $_POST['prezime'] ?? '',
            $_POST['jmbag'] ?? '',
            (int)($_POST['godina'] ?? 0),
            (float)($_POST['prosjek'] ?? 0),
            $odabraniSmjer 
        );

        
        $noviStudent->spremi();
        $poruka = "Student uspješno upisan!";
        $tipPoruke = "uspjeh";

    } catch (ValidationException | SmjerException $e) {
       
        $poruka = $e->getMessage();
        $tipPoruke = "greska";
    } catch (\Exception $e) {
        $poruka = "Greška: " . $e->getMessage();
        $tipPoruke = "greska";
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Unos Studenta</title>
    <link rel="stylesheet" href="Assets/style.css">
</head>
<body>
    <nav>
        <a href="index.php">Početna</a> |
        <a href="smjer_form.php">Novi Smjer</a> |
        <a href="student_form.php">Novi Student</a> |
        <a href="pregled_sve.php">Pregled svega</a>
    </nav>

    <h1>Unos novog studenta</h1>

    <?php if ($poruka): ?>
        <div class="poruka <?= $tipPoruke ?>">
            <?= $poruka ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Ime:</label>
            <input type="text" name="ime" required>
        </div>
        <div class="form-group">
            <label>Prezime:</label>
            <input type="text" name="prezime" required>
        </div>
        <div class="form-group">
            <label>JMBAG:</label>
            <input type="text" name="jmbag" required>
        </div>
        <div class="form-group">
            <label>Godina studija:</label>
            <input type="number" name="godina" required>
        </div>
        <div class="form-group">
            <label>Prosjek:</label>
            <input type="number" step="0.1" name="prosjek" required>
        </div>
        <div class="form-group">
            <label>Odaberite smjer:</label>
            <select name="smjer_id" required>
                <option value="">-- Odaberi --</option>
                <?php foreach ($sviSmjerovi as $s): ?>
                    <option value="<?= $s['id'] ?>">
                        <?= $s['naziv'] ?> <?= !$s['aktivan'] ? '(NEAKTIVAN)' : '' ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit">Upiši studenta</button>
    </form>
</body>
</html>
