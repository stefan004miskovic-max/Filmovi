<?php

class Film {

    private $pdo;

    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Prikaz svih filmova
    public function prikaziFilmove() {
        $upit = $this->pdo->prepare("SELECT * FROM filmovi ORDER BY id DESC");
        $upit->execute();

        return $upit->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function dodajFilm($naziv, $zanr, $godina, $ocena) {

        try {
            $this->pdo->beginTransaction();

            $upit = $this->pdo->prepare(
                "INSERT INTO filmovi (naziv, zanr, godina, ocena)
                 VALUES (:naziv, :zanr, :godina, :ocena)"
            );

            $upit->execute([
                ":naziv" => $naziv,
                ":zanr" => $zanr,
                ":godina" => $godina,
                ":ocena" => $ocena
            ]);

            $filmId = $this->pdo->lastInsertId();

            $istorija = $this->pdo->prepare(
                "INSERT INTO istorija (film_id, opis)
                 VALUES (:film_id, :opis)"
            );

            $istorija->execute([
                ":film_id" => $filmId,
                ":opis" => "Dodat je film: " . $naziv
            ]);

            $this->pdo->commit();

            return true;

        } catch (PDOException $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    
    public function izmeniFilm($id, $naziv, $zanr, $godina, $ocena) {

        $upit = $this->pdo->prepare(
            "UPDATE filmovi
             SET naziv = :naziv, zanr = :zanr,
                 godina = :godina, ocena = :ocena
             WHERE id = :id"
        );

        return $upit->execute([
            ":naziv" => $naziv,
            ":zanr" => $zanr,
            ":godina" => $godina,
            ":ocena" => $ocena,
            ":id" => $id
        ]);
    }

    
    public function obrisiFilm($id) {

        $upit = $this->pdo->prepare(
            "DELETE FROM filmovi WHERE id = :id"
        );

        return $upit->execute([
            ":id" => $id
        ]);
    }
}

?>