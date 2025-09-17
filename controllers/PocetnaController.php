<?php
require_once 'models/KursModel.php';

class PocetnaController {
    private $db;
    private $kursModel;

    public function __construct($db) {
        $this->db = $db;
        $this->kursModel = new KursModel($db);
    }

    public function index() {
        $kursevi = $this->kursModel->dohvatiSveKurseve();
        include 'views/pocetna.php';
    }
}
?>