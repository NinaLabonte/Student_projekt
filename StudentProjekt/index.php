<?php
require_once 'bootstrap.php';
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Student Projekt - OOP PHP</title>
    <link rel="stylesheet" href="Assets/style.css">
</head>
<body>
    <div class="container">
        <h1>Sustav za upravljanje studentima</h1>
        <p>Dobrodošli u PHP OOP aplikaciju za vođenje evidencije studenata i smjerova.</p>
        
        <div class="menu-grid">
            <div class="menu-card">
                <h3>Smjerovi</h3>
                <a href="smjer_form.php" class="btn">Dodaj novi smjer</a>
                <a href="pregled_smjerova.php" class="btn btn-outline">Pregledaj smjerove</a>
            </div>

            <div class="menu-card">
                <h3>Studenti</h3>
                <a href="student_form.php" class="btn">Upiši novog studenta</a>
                <a href="pregled_sve.php" class="btn btn-outline">Pregledaj sve podatke</a>
            </div>
        </div>
    </div>
</body>
</html>
