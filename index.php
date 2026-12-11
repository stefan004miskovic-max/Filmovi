<?php

require_once "konekcija.php";
require_once "Film.php";

$film = new Film($pdo);
$poruka = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $akcija = $_POST["akcija"];

    if ($akcija == "obrisi") {

        $id = $_POST["id"];

        if (ctype_digit($id)) {
            $film->obrisiFilm($id);
        }

        header("Location: index.php");
        exit;
    }

    if ($akcija == "izmeni") {

        $id = $_POST["id"];
        $naziv = trim($_POST["naziv"]);
        $zanr = trim($_POST["zanr"]);
        $godina = $_POST["godina"];
        $ocena = $_POST["ocena"];

        if (
            ctype_digit($id) &&
            $naziv != "" &&
            $zanr != "" &&
            ctype_digit($godina) &&
            $godina >= 1888 &&
            $godina <= 2026 &&
            ctype_digit($ocena) &&
            $ocena >= 1 &&
            $ocena <= 10
        ) {
            $film->izmeniFilm($id, $naziv, $zanr, $godina, $ocena);
        }

        header("Location: index.php");
        exit;
    }
}


$filmovi = $film->prikaziFilmove();

?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Evidencija filmova</title>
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
    <h2>Lista filmova</h2>

    <?php if (count($filmovi) == 0): ?>
        <p>Trenutno nema unetih filmova.</p>
    <?php else: ?>

        <?php foreach ($filmovi as $f): ?>

            <section class="film">

                <form method="POST">

                    <input type="hidden" name="id"
                           value="<?php echo $f['id']; ?>">

                    <label>Naziv:</label>
                    <input type="text" name="naziv"
                           value="<?php echo htmlspecialchars($f['naziv']); ?>"
                           required>

                    <label>Zanr:</label>
                    <input type="text" name="zanr"
                           value="<?php echo htmlspecialchars($f['zanr']); ?>"
                           required>

                    <label>Godina:</label>
                    <input type="number" name="godina"
                           value="<?php echo $f['godina']; ?>" required>

                    <label>Ocena:</label>
                    <input type="number" name="ocena" min="1" max="10"
                           value="<?php echo $f['ocena']; ?>" required>

                    <button type="submit" name="akcija" value="izmeni">
                        Sacuvaj izmenu
                    </button>

                </form>

                <form method="POST"
                      onsubmit="return confirm('Da li ste sigurni da zelite da obrisete film?');">

                    <input type="hidden" name="id"
                           value="<?php echo $f['id']; ?>">

                    <button type="submit" name="akcija" value="obrisi"
                            class="obrisi">
                        Obrisi film
                    </button>

                </form>

            </section>

        <?php endforeach; ?>

    <?php endif; ?>

</main>

</body>
</html>