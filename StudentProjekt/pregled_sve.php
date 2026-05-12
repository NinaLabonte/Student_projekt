<?php
require_once 'bootstrap.php';

use Models\Student;


$studenti = Student::dohvatiStudenteSaSmjerovima();
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Pregled Studenata i Smjerova</title>
    <link rel="stylesheet" href="Assets/style.css">
</head>
<body>
    <nav>
        <a href="index.php">Početna</a> |
        <a href="smjer_form.php">Novi Smjer</a> |
        <a href="student_form.php">Novi Student</a> |
        <a href="pregled_sve.php">Pregled svega</a>
    </nav>

    <h1>Popis studenata i njihovih smjerova</h1>

    <table>
        <thead>
            <tr>
                <th>Student (Ime i prezime)</th>
                <th>JMBAG</th>
                <th>Godina</th>
                <th>Prosjek</th>
                <th>Smjer</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($studenti)): ?>
                <tr>
                    <td colspan="6">Nema upisanih studenata.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($studenti as $s): ?>
                    <tr class="<?= $s->jeOdlikas() ? 'odlikas' : '' ?>">
                        <td><?= $s->getPunoIme() ?></td>
                        <td><?= $s->getJmbag($s->getJmbag()) ?></td>
                        <td><?= $s->getGodinaStudija() ?>.</td> 
                        <td><?= number_format($s->getProsjek(), 2) ?></td>
                        <td><?= $s->getSmjer()->getNaziv() ?></td>
                        <td>
                            <?= $s->jeOdlikas() ? '<strong>Odlikaš</strong>' : 'Redovan' ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
