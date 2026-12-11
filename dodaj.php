<?php

require_once "konekcija.php";
require_once "Film.php";

$film = new Film($pdo);
$poruka = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $naziv = trim($_POST["naziv"]);
    $zanr = trim($_POST["zanr"]);
    $godina = $_POST["godina"];
    $ocena = $_POST["ocena"];

    
    if ($naziv == "" || $zanr == "") {
        $poruka = "Unesite naziv i zanr filma.";
    }
    elseif (!ctype_digit($godina) || $godina < 1888 || $godina > 2026) {
        $poruka = "Godina mora biti broj izmedju 1888 i 2026.";
    }
    elseif (!ctype_digit($ocena) || $ocena < 1 || $ocena > 10) {
        $poruka = "Ocena mora biti broj od 1 do 10.";
    }
    else {
        if ($film->dodajFilm($naziv, $zanr, $godina, $ocena)) {
            header("Location: index.php");
            exit;
        } else {
            $poruka = "Doslo je do greske prilikom dodavanja filma.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Dodavanje filma</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Evidencija filmova</h1>

    <nav>
        <a href="index.php">Pocetna</a>
        <a href="dodaj.php">Dodaj film</a>
    </nav>
</header>

<main>
    <h2>Dodavanje novog filma</h2>

    <?php if ($poruka != ""): ?>
        <p class="poruka"><?php echo htmlspecialchars($poruka); ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Naziv filma:</label>
        <input type="text" name="naziv" required>

        <label>Zanr:</label>
        <input type="text" name="zanr" required>

        <label>Godina:</label>
        <input type="number" name="godina" required>

        <label>Ocena (1-10):</label>
        <input type="number" name="ocena" min="1" max="10" required>

        <button type="submit">Dodaj film</button>

    </form>
</main>

</body>
</html>