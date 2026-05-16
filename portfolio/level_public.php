<?php
$objL = new Level();
$data = $objL->index();
?>

<div class="mb-3">
    <h4 class="text-primary fw-bold">
    <i class="bi bi-layers me-2"></i>Level Pendidikan
    </h4>
    <hr>
</div>

<ul class="list-group">
<?php if (!empty($data)): ?>
    <?php foreach ($data as $row): ?>
    <li class="list-group-item">
        <?= htmlspecialchars($row['nama']) ?>
    </li>
    <?php endforeach; ?>
<?php else: ?>
    <li class="list-group-item text-muted">Belum ada data</li>
<?php endif; ?>
</ul>