<?php
require_once 'models/KorisnikModel.php';
class AuthController {
    private $model;

    public function __construct($db) {
        $this->model = new KorisnikModel($db);
    }

    public function registracija() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $ime = $_POST['ime'];
            $prezime = $_POST['prezime'];
            $email = $_POST['email'];
            $lozinka = $_POST['lozinka'];

            if($this->model->registruj($ime, $prezime, $email, $lozinka)) {
                echo "Uspešna registracija! Sada se možete prijaviti.";
            } else {
                echo "Došlo je do greške pri registraciji.";
            }
        } else {
            include 'views/auth/registracija.php';
        }
    }

    public function prijava() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'];
            $lozinka = $_POST['lozinka'];

            $korisnik = $this->model->prijavi($email, $lozinka);
            if($korisnik) {
                $_SESSION['korisnik_id'] = $korisnik['id'];
                $_SESSION['tip_korisnika'] = $korisnik['tip_korisnika'];
                $_SESSION['email'] = $korisnik['email'];
                header('Location: index.php?stranica=pocetna');
            } else {
                echo "Pogrešan email ili lozinka.";
            }
        } else {
            include 'views/auth/prijava.php';
        }
    }

    public function odjava() {
        session_destroy();
        header('Location: index.php?stranica=pocetna');
    }
}
?>