<?php
session_start();
include_once '../koneksi.php';
include_once '../models/Level.php';
include_once '../models/Studies.php';

if (!isset($_SESSION['MEMBER'])) {
    header('location: ../index.php?hal=login');
    exit;
}

$obj = new Studies();
$proses = $_POST['proses'] ?? '';

function uploadFoto($file, $oldFoto = '') {
    if (isset($file['name']) && $file['name'] != '') {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newName = 'school_' . time() . '.' . $ext;
        $target = '../img/' . $newName;
        if (move_uploaded_file($file['tmp_name'], $target)) {
            // hapus foto lama jika ada
            if ($oldFoto && file_exists('../img/' . $oldFoto)) {
                unlink('../img/' . $oldFoto);
            }
            return $newName;
        }
    }
    return $oldFoto;
}

if ($proses == 'simpan') {
    $data = [
        'nama'        => trim($_POST['nama']),
        'idlevel'     => $_POST['idlevel'],
        'keterangan'  => trim($_POST['keterangan']),
        'tahun_lulus' => $_POST['tahun_lulus'],
    ];
    $foto = uploadFoto($_FILES['foto_sekolah'] ?? []);
    if ($obj->insert($data, $foto)) {
        $_SESSION['msg'] = 'Data berhasil ditambahkan!';
        $_SESSION['msg_type'] = 'success';
    } else {
        $_SESSION['msg'] = 'Gagal menambahkan data!';
        $_SESSION['msg_type'] = 'danger';
    }
    header('location: ../index.php?hal=studies_list');
    exit;
}

if ($proses == 'ubah') {
    $data = [
        'id'          => $_POST['id'],
        'nama'        => trim($_POST['nama']),
        'idlevel'     => $_POST['idlevel'],
        'keterangan'  => trim($_POST['keterangan']),
        'tahun_lulus' => $_POST['tahun_lulus'],
    ];
    $foto = uploadFoto($_FILES['foto_sekolah'] ?? [], $_POST['foto_lama'] ?? '');
    if ($obj->update($data, $foto)) {
        $_SESSION['msg'] = 'Data berhasil diubah!';
        $_SESSION['msg_type'] = 'success';
    } else {
        $_SESSION['msg'] = 'Gagal mengubah data!';
        $_SESSION['msg_type'] = 'danger';
    }
    header('location: ../index.php?hal=studies_list');
    exit;
}

if ($proses == 'hapus') {
    $row = $obj->getStudies($_POST['id']);
    if ($obj->delete($_POST['id'])) {
        if ($row && $row['foto_sekolah'] && file_exists('../img/' . $row['foto_sekolah'])) {
            unlink('../img/' . $row['foto_sekolah']);
        }
        $_SESSION['msg'] = 'Data berhasil dihapus!';
        $_SESSION['msg_type'] = 'success';
    } else {
        $_SESSION['msg'] = 'Gagal menghapus data!';
        $_SESSION['msg_type'] = 'danger';
    }
    header('location: ../index.php?hal=studies_list');
    exit;
}

header('location: ../index.php?hal=studies_list');
?>
