<?php
$keyword = htmlspecialchars($_GET['keyword'] ?? '');

$objS = new Studies();
$data = $objS->index($keyword);
?>

<div class="mb-3">
    <h4 class="text-primary fw-bold">
        <i class="bi bi-mortarboard me-2"></i>Riwayat Pendidikan
    </h4>
    <hr>
</div>

<form method="GET" action="index.php" class="d-flex gap-2 mb-4">
    <input type="hidden" name="hal" value="studies_public">
    <input type="text" name="keyword" class="form-control"
            placeholder="Cari pendidikan..."
            value="<?= $keyword ?>">
    <button class="btn btn-warning fw-bold text-dark px-3" type="submit">
        SEARCH
    </button>
</form>

<div class="row">
<?php if (!empty($data)): ?>
    <?php foreach ($data as $row): ?>
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h5 class="fw-bold"><?= htmlspecialchars($row['nama']) ?></h5>
            <span class="badge bg-primary">
                <?= htmlspecialchars($row['nama_level'] ?? '-') ?>
            </span>
            <p class="mt-2 mb-0 text-muted">
                Tahun Lulus: <?= htmlspecialchars($row['tahun_lulus']) ?>
            </p>
        </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php else: ?>
    <p class="text-muted">
        <?= $keyword ? "Data \"$keyword\" tidak ditemukan" : "Belum ada data pendidikan" ?>
    </p>
<?php endif; ?>
</div>