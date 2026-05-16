<div class="card mb-3 shadow-sm">
  <div class="card-header bg-primary text-white fw-bold">
    <i class="bi bi-person-circle me-2"></i>Quick Profile
  </div>
  <div class="card-body text-center">
    <img src="img/profil.jpeg" class="rounded-circle mb-2" width="80" height="80"
        style="object-fit:cover;" alt="Foto Profil">
    <h6 class="fw-bold mb-0">Ridho Addin</h6>
    <small class="text-muted">Mahasiswa Teknik Informatika</small>
  </div>
</div>

<div class="card shadow-sm mb-3">
  <div class="card-header bg-primary text-white fw-bold">
    <i class="bi bi-list-ul me-2"></i>Navigasi Cepat
  </div>
  <div class="list-group list-group-flush">
    <a href="index.php?hal=home"
      class="list-group-item list-group-item-action <?= (!isset($_GET['hal']) || $_GET['hal']=='home') ? 'active' : '' ?>">
      <i class="bi bi-house-door me-2"></i>Home
    </a>
    <a href="index.php?hal=about"
      class="list-group-item list-group-item-action <?= (isset($_GET['hal']) && $_GET['hal']=='about') ? 'active' : '' ?>">
      <i class="bi bi-person me-2"></i>About Me
    </a>
    <a href="index.php?hal=contact"
      class="list-group-item list-group-item-action <?= (isset($_GET['hal']) && $_GET['hal']=='contact') ? 'active' : '' ?>">
      <i class="bi bi-envelope me-2"></i>Contact Me
    </a>
    <a href="index.php?hal=level_public"
      class="list-group-item list-group-item-action <?= (isset($_GET['hal']) && $_GET['hal']=='level_public') ? 'active' : '' ?>">
      <i class="bi bi-layers me-2"></i>Level
    </a>
    <a href="index.php?hal=studies_public"
      class="list-group-item list-group-item-action <?= (isset($_GET['hal']) && $_GET['hal']=='studies_public') ? 'active' : '' ?>">
      <i class="bi bi-mortarboard me-2"></i>Studies
    </a>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header bg-info text-white fw-bold">
    <i class="bi bi-info-circle me-2"></i>Info
  </div>
  <div class="card-body">
    <p class="small mb-1"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Jakarta Selatan, Indonesia</p>
    <p class="small mb-1"><i class="bi bi-calendar-check text-success me-1"></i> <?= date('d M Y') ?></p>
    <p class="small mb-0"><i class="bi bi-envelope-fill text-primary me-1"></i> ridhoaddin@gmail.com</p>
  </div>
</div>