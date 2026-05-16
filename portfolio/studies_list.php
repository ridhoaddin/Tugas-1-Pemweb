<?php
if (!isset($_SESSION['MEMBER'])) {
    header('location: index.php?hal=login');
    exit;
}
$objS = new Studies();
$objL = new Level();

$keyword = trim($_GET['keyword'] ?? '');
$rs = $objS->index($keyword);
?>
<div class="mb-3">
  <h4 class="text-primary fw-bold"><i class="bi bi-mortarboard me-2"></i>Data Riwayat Pendidikan</h4>
  <hr>
</div>

<?php if ($keyword): ?>
<div class="alert alert-info py-2">
  <i class="bi bi-search me-1"></i>Hasil pencarian untuk: <strong><?= htmlspecialchars($keyword) ?></strong>
  <a href="index.php?hal=studies_list" class="btn btn-sm btn-outline-secondary ms-2">
    <i class="bi bi-x me-1"></i>Reset
  </a>
</div>
<?php endif; ?>

<?php if(isset($_SESSION['msg'])): ?>
<div class="alert alert-<?= $_SESSION['msg_type'] ?> alert-dismissible fade show">
  <i class="bi bi-check-circle me-2"></i><?= $_SESSION['msg'] ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['msg']); unset($_SESSION['msg_type']); endif; ?>

<a href="index.php?hal=studies_form" class="btn btn-primary mb-3">
  <i class="bi bi-plus-circle me-1"></i>Tambah Studies
</a>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <table class="table table-striped table-hover mb-0">
      <thead class="table-primary">
        <tr>
          <th>No</th>
          <th>Nama Sekolah</th>
          <th>Level</th>
          <th>Tahun Lulus</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($rs)):
          $no = 1;
          foreach ($rs as $row): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><span class="badge bg-primary"><?= htmlspecialchars($row['nama_level'] ?? '-') ?></span></td>
            <td><?= htmlspecialchars($row['tahun_lulus']) ?></td>
            <td>
              <a href="index.php?hal=studies_detail&id=<?= $row['id'] ?>" class="btn btn-info btn-sm" title="Detail">
                <i class="bi bi-eye"></i>
              </a>
              <a href="index.php?hal=studies_form&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm" title="Edit">
                <i class="bi bi-pencil"></i>
              </a>
              <form method="POST" action="controller/studiesController.php" style="display:inline;">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <button type="submit" name="proses" value="hapus" class="btn btn-danger btn-sm"
                  onclick="return confirm('Yakin hapus data ini?')">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </td>
          </tr>
          <?php endforeach;
        else: ?>
          <tr><td colspan="5" class="text-center text-muted py-3">
            <?= $keyword ? 'Tidak ada hasil untuk "'.$keyword.'"' : 'Data belum tersedia' ?>
          </td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
