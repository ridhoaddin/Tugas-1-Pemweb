<?php
if (!isset($_SESSION['MEMBER'])) {
    header('location: index.php?hal=login');
    exit;
}
$id = $_GET['id'] ?? null;
if (!$id) { header('location: index.php?hal=studies_list'); exit; }
$obj = new Studies();
$row = $obj->getStudies($id);
if (!$row) { echo '<div class="alert alert-danger">Data tidak ditemukan</div>'; return; }
?>
<div class="mb-3">
  <h4 class="text-primary fw-bold"><i class="bi bi-mortarboard me-2"></i>Detail Riwayat Pendidikan</h4>
  <hr>
</div>
<div class="card shadow-sm">
  <div class="card-body">
    <?php if ($row['foto_sekolah']): ?>
    <img src="img/<?= htmlspecialchars($row['foto_sekolah']) ?>" class="img-fluid rounded mb-3" style="max-height:200px;object-fit:cover;" alt="Foto Sekolah">
    <?php else: ?>
    <img src="img/nophoto.jpg" class="img-fluid rounded mb-3" style="max-height:200px;object-fit:cover;" alt="No Photo">
    <?php endif; ?>
    <table class="table table-bordered">
      <tr><th width="35%">Nama Sekolah</th><td><?= htmlspecialchars($row['nama']) ?></td></tr>
      <tr><th>Level</th><td><span class="badge bg-primary"><?= htmlspecialchars($row['nama_level'] ?? '-') ?></span></td></tr>
      <tr><th>Keterangan</th><td><?= htmlspecialchars($row['keterangan']) ?></td></tr>
      <tr><th>Tahun Lulus</th><td><?= htmlspecialchars($row['tahun_lulus']) ?></td></tr>
    </table>
    <div class="d-flex gap-2">
      <a href="index.php?hal=studies_form&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
        <i class="bi bi-pencil me-1"></i>Edit
      </a>
      <a href="index.php?hal=studies_list" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
      </a>
    </div>
  </div>
</div>
