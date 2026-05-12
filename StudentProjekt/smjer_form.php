<?php
require_once 'bootstrap.php';

use Models\Smjer;
use Exceptions\ValidationException;

$poruka = "";
$tipPoruke = ""; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $naziv = $_POST['naziv'] ?? '';
        $trajanje = (int)($_POST['trajanje'] ?? 0);
        $aktivan = isset($_POST['aktivan']); 

        
        $noviSmjer = new Smjer($naziv, $trajanje, $aktivan);
        
       
        $noviSmjer->spremi();

        $poruka = "Smjer uspješno spremljen!";
        $tipPoruke = "uspjeh";
    } catch (ValidationException $e) {
        $poruka = "Greška kod unosa: " . $e->getMessage();
        $tipPoruke = "greska";
    } catch (\Exception $e) {
        $poruka = "Došlo je do neočekivane greške.";
        $tipPoruke = "greska";
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Unos Smjera</title>
    <link rel="stylesheet" href="Assets/style.css">
</head>
<body>
    <nav>
        <a href="index.php">Početna</a> |
        <a href="smjer_form.php">Novi Smjer</a> |
        <a href="student_form.php">Novi Student</a> |
        <a href="pregled_sve.php">Pregled svega</a>
    </nav>

    <h1>Unos novog smjera</h1>

    <?php if ($poruka): ?>
        <div class="poruka <?= $tipPoruke ?>">
            <?= $poruka ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Naziv smjera:</label>
            <input type="text" name="naziv" required>
        </div>

        <div class="form-group">
            <label>Trajanje (godina):</label>
            <input type="number" name="trajanje" required>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="aktivan" checked> Aktivan smjer
            </label>
        </div>

        <button type="submit">Spremi smjer</button>
    </form>
</body>
</html>
