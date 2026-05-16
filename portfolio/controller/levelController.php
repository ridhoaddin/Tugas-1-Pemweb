<?php
session_start();
include_once '../koneksi.php';
include_once '../models/Level.php';

if (!isset($_SESSION['MEMBER'])) {
    header('location: ../index.php?hal=login');
    exit;
}

$obj = new Level();
$proses = $_POST['proses'] ?? '';

if ($proses == 'simpan') {
    $data = ['nama' => trim($_POST['nama'])];
    if ($obj->insert($data)) {
        $_SESSION['msg'] = 'Data berhasil ditambahkan!';
        $_SESSION['msg_type'] = 'success';
    } else {
        $_SESSION['msg'] = 'Gagal menambahkan data!';
        $_SESSION['msg_type'] = 'danger';
    }
    header('location: ../index.php?hal=level_list');
    exit;
}

if ($proses == 'ubah') {
    $data = ['id' => $_POST['id'], 'nama' => trim($_POST['nama'])];
    if ($obj->update($data)) {
        $_SESSION['msg'] = 'Data berhasil diubah!';
        $_SESSION['msg_type'] = 'success';
    } else {
        $_SESSION['msg'] = 'Gagal mengubah data!';
        $_SESSION['msg_type'] = 'danger';
    }
    header('location: ../index.php?hal=level_list');
    exit;
}

if ($proses == 'hapus') {
    if ($obj->delete($_POST['id'])) {
        $_SESSION['msg'] = 'Data berhasil dihapus!';
        $_SESSION['msg_type'] = 'success';
    } else {
        $_SESSION['msg'] = 'Gagal menghapus data!';
        $_SESSION['msg_type'] = 'danger';
    }
    header('location: ../index.php?hal=level_list');
    exit;
}

header('location: ../index.php?hal=level_list');
?>
