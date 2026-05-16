<?php
class Level {
    private $db;
    public function __construct() {
        global $dbh;
        $this->db = $dbh;
    }
    public function index() {
        $stmt = $this->db->prepare("SELECT * FROM level ORDER BY id ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getLevel($id) {
        $stmt = $this->db->prepare("SELECT * FROM level WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function insert($data) {
        $stmt = $this->db->prepare("INSERT INTO level (nama) VALUES (?)");
        return $stmt->execute([$data['nama']]);
    }
    public function update($data) {
        $stmt = $this->db->prepare("UPDATE level SET nama=? WHERE id=?");
        return $stmt->execute([$data['nama'], $data['id']]);
    }
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM level WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>
