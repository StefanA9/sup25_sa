<?php
class KorisnikModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function registruj($ime, $prezime, $email, $lozinka) {
        $hesiranaLozinka = password_hash($lozinka, PASSWORD_DEFAULT);
        $sql = "INSERT INTO korisnici_sa (ime, prezime, email, lozinka) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$ime, $prezime, $email, $hesiranaLozinka]);
    }

    public function prijavi($email, $lozinka) {
        $sql = "SELECT * FROM korisnici_sa WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $korisnik = $stmt->fetch(PDO::FETCH_ASSOC);

        if($korisnik && password_verify($lozinka, $korisnik['lozinka'])) {
            return $korisnik;
        }
        return false;
    }
}
?>