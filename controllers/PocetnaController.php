<?php
class PocetnaController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function index() {
        // Ucitaj view za pocetnu stranicu
        include 'views/pocetna.php';
    }
}
?>