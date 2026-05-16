<?php
if (!isset($_SESSION['MEMBER'])) {
    header('location: index.php?hal=login');
    exit;
}
$id = $_GET['id'] ?? null;
$objS = new Studies();
$objL = new Level();
$row = $id ? $objS->getStudies($id) : [];
$levels = $objL->index();
function val($r,$k){ return isset($r[$k]) ? htmlspecialchars($r[$k]) : ''; }
?>
<div class="mb-3">
  <h4 class="text-primary fw-bold"><i class="bi bi-mortarboard me-2"></i><?= $id ? 'Edit' : 'Tambah' ?> Riwayat Pendidikan</h4>
  <hr>
</div>
<div class="card shadow-sm">
  <div class="card-body">
    <form method="POST" action="controller/studiesController.php" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label fw-bold">Nama Sekolah/Perguruan Tinggi</label>
        <input type="text" name="nama" class="form-control" value="<?= val($row,'nama') ?>" placeholder="Contoh: SD Negeri 1 Jakarta" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-bold">Level Pendidikan</label>
        <select name="idlevel" class="form-select" required>
          <option value="">-- Pilih Level --</option>
          <?php foreach ($levels as $lv): ?>
          <option value="<?= $lv['id'] ?>" <?= (val($row,'idlevel') == $lv['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($lv['nama']) ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label fw-bold">Keterangan</label>
        <textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan singkat..."><?= val($row,'keterangan') ?></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label fw-bold">Tahun Lulus</label>
        <input type="number" name="tahun_lulus" class="form-control" value="<?= val($row,'tahun_lulus') ?>" min="1990" max="2099" placeholder="Contoh: 2020" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-bold">Foto Sekolah</label>
        <?php if ($id && val($row,'foto_sekolah')): ?>
          <div class="mb-2">
            <img src="img/<?= val($row,'foto_sekolah') ?>" width="100" class="rounded border" alt="foto">
            <small class="text-muted ms-2">Foto saat ini</small>
          </div>
        <?php endif; ?>
        <input type="file" name="foto_sekolah" class="form-control" accept="image/*">
        <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
      </div>
      <?php if ($id): ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="foto_lama" value="<?= val($row,'foto_sekolah') ?>">
        <button class="btn btn-success" name="proses" value="ubah"><i class="bi bi-save me-1"></i>Ubah</button>
      <?php else: ?>
        <button class="btn btn-primary" name="proses" value="simpan"><i class="bi bi-save me-1"></i>Simpan</button>
      <?php endif; ?>
      <a href="index.php?hal=studies_list" class="btn btn-secondary ms-2"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </form>
  </div>
</div>
