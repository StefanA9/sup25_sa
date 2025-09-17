<?php
class KursModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function dohvatiSveKurseve() {
        $sql = "SELECT * FROM kursevi_sa";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>