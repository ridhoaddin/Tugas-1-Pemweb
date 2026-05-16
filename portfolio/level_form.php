<?php
if (!isset($_SESSION['MEMBER'])) {
    header('location: index.php?hal=login');
    exit;
}
$id = $_GET['id'] ?? null;
$obj = new Level();
$row = $id ? $obj->getLevel($id) : [];
function val($r,$k){ return isset($r[$k]) ? htmlspecialchars($r[$k]) : ''; }
?>
<div class="mb-3">
  <h4 class="text-primary fw-bold"><i class="bi bi-layers me-2"></i><?= $id ? 'Edit' : 'Tambah' ?> Level Pendidikan</h4>
  <hr>
</div>
<div class="card shadow-sm">
  <div class="card-body">
    <form method="POST" action="controller/levelController.php">
      <div class="mb-3">
        <label class="form-label fw-bold">Nama Level</label>
        <input type="text" name="nama" class="form-control" value="<?= val($row,'nama') ?>" placeholder="Contoh: TK, SD, SMP, SMA, S1, ..." required>
      </div>
      <?php if ($id): ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <button class="btn btn-success" name="proses" value="ubah"><i class="bi bi-save me-1"></i>Ubah</button>
      <?php else: ?>
        <button class="btn btn-primary" name="proses" value="simpan"><i class="bi bi-save me-1"></i>Simpan</button>
      <?php endif; ?>
      <a href="index.php?hal=level_list" class="btn btn-secondary ms-2"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </form>
  </div>
</div>
