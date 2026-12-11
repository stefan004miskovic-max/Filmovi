<?php

$host = "localhost";
$baza = "filmovi";
$korisnik = "root";
$lozinka = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$baza;charset=utf8mb4",
        $korisnik,
        $lozinka
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Greska pri povezivanju sa bazom: " . $e->getMessage());
}

?>