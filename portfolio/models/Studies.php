<?php
class Studies {
    private $db;
    public function __construct() {
        global $dbh;
        $this->db = $dbh;
    }
    public function index($keyword = '') {
        if ($keyword) {
            $stmt = $this->db->prepare(
                "SELECT s.*, l.nama as nama_level FROM studies s
                LEFT JOIN level l ON s.idlevel = l.id
                WHERE s.nama LIKE ? OR s.keterangan LIKE ? OR l.nama LIKE ?
                ORDER BY s.id ASC"
            );
            $k = '%' . $keyword . '%';
            $stmt->execute([$k, $k, $k]);
        } else {
            $stmt = $this->db->prepare(
                "SELECT s.*, l.nama as nama_level FROM studies s
                LEFT JOIN level l ON s.idlevel = l.id
                ORDER BY s.id ASC"
            );
            $stmt->execute();
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getStudies($id) {
        $stmt = $this->db->prepare(
            "SELECT s.*, l.nama as nama_level FROM studies s
            LEFT JOIN level l ON s.idlevel = l.id WHERE s.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function insert($data, $foto) {
        $stmt = $this->db->prepare(
            "INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) VALUES (?,?,?,?,?)"
        );
        return $stmt->execute([$data['nama'], $data['idlevel'], $data['keterangan'], $data['tahun_lulus'], $foto]);
    }
    public function update($data, $foto) {
        $stmt = $this->db->prepare(
            "UPDATE studies SET nama=?, idlevel=?, keterangan=?, tahun_lulus=?, foto_sekolah=? WHERE id=?"
        );
        return $stmt->execute([$data['nama'], $data['idlevel'], $data['keterangan'], $data['tahun_lulus'], $foto, $data['id']]);
    }
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM studies WHERE id=?");
        return $stmt->execute([$id]);
    }
    public function search($keyword) {
    $keyword = "%$keyword%";
    $stmt = $this->conn->prepare("
        SELECT s.*, l.nama_level 
        FROM studies s
        LEFT JOIN level l ON s.id_level = l.id_level
        WHERE s.nama LIKE ?
        ORDER BY s.tahun_lulus DESC
    ");
    $stmt->bind_param('s', $keyword);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>
