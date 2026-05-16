<?php
$obj = new Level();
$rs = $obj->index();
?>
<div class="mb-3">
  <h4 class="text-primary fw-bold"><i class="bi bi-layers me-2"></i>Data Level Pendidikan</h4>
  <hr>
</div>

<?php if(isset($_SESSION['msg'])): ?>
<div class="alert alert-<?= $_SESSION['msg_type'] ?> alert-dismissible fade show" role="alert">
  <i class="bi bi-check-circle me-2"></i><?= $_SESSION['msg'] ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['msg']); unset($_SESSION['msg_type']); endif; ?>

<a href="index.php?hal=level_form" class="btn btn-primary mb-3">
  <i class="bi bi-plus-circle me-1"></i>Tambah Level
</a>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <table class="table table-striped table-hover mb-0">
      <thead class="table-primary">
        <tr>
          <th width="5%">No</th>
          <th>Nama Level</th>
          <th width="20%">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($rs)):
          $no = 1;
          foreach ($rs as $row): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td>
              <a href="index.php?hal=level_form&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm" title="Edit">
                <i class="bi bi-pencil"></i>
              </a>
              <form method="POST" action="controller/levelController.php" style="display:inline;">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <button type="submit" name="proses" value="hapus" class="btn btn-danger btn-sm"
                  onclick="return confirm('Yakin hapus data ini?')" title="Hapus">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </td>
          </tr>
          <?php endforeach;
        else: ?>
          <tr><td colspan="3" class="text-center text-muted py-3">Data belum tersedia</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
