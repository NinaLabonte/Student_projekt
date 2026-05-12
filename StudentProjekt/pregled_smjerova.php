<?php
require_once 'bootstrap.php';
use Models\Smjer;

$smjerovi = Smjer::dohvatiSve();
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Pregled Smjerova</title>
    <link rel="stylesheet" href="Assets/style.css">
</head>
<body>
    <nav>
        <a href="index.php">Početna</a> |
        <a href="smjer_form.php">Novi Smjer</a> |
        <a href="student_form.php">Novi Student</a> |
        <a href="pregled_sve.php">Pregled svega</a>
    </nav>

    <h1>Popis svih smjerova</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Naziv smjera</th>
                <th>Trajanje (god)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($smjerovi)): ?>
                <tr><td colspan="4">Nema unesenih smjerova.</td></tr>
            <?php else: ?>
                <?php foreach ($smjerovi as $s): ?>
                <tr>
                    <td><?= $s['id'] ?></td>
                    <td><?= $s['naziv'] ?></td>
                    <td><?= $s['trajanjeGodina'] ?></td>
                    <td><?= $s['aktivan'] ? 'Aktivan' : 'Neaktivan' ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
