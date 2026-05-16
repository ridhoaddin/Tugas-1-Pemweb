<?php
class Member {
    private $db;
    public function __construct() {
        global $dbh;
        $this->db = $dbh;
    }
    public function cekLogin($data) {
        $stmt = $this->db->prepare("SELECT * FROM member WHERE username = ? AND password = MD5(?) LIMIT 1");
        $stmt->execute([$data[0], $data[1]]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
