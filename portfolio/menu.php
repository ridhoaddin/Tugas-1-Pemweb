<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">
      <i class="bi bi-person-circle me-1"></i> Ridho Addin
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPortfolio">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarPortfolio">

      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link <?= (!isset($_GET['hal']) || $_GET['hal']=='home') ? 'active' : '' ?>" href="index.php?hal=home">
            <i class="bi bi-house-door me-1"></i>Home
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= (isset($_GET['hal']) && $_GET['hal']=='about') ? 'active' : '' ?>" href="index.php?hal=about">
            <i class="bi bi-person me-1"></i>About Me
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= (isset($_GET['hal']) && $_GET['hal']=='contact') ? 'active' : '' ?>" href="index.php?hal=contact">
            <i class="bi bi-envelope me-1"></i>Contact Me
          </a>
        </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle <?= (isset($_GET['hal']) && in_array($_GET['hal'],['level_list','level_form','studies_list','studies_form','studies_detail'])) ? 'active' : '' ?>"
              href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-book me-1"></i>My Studies
            </a>
            <ul class="dropdown-menu">

          <?php if (!isset($_SESSION['MEMBER'])): ?>
            <li>
              <a class="dropdown-item" href="index.php?hal=level_public">
                <i class="bi bi-layers me-1"></i>Level
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="index.php?hal=studies_public">
                <i class="bi bi-mortarboard me-1"></i>Studies
              </a>
            </li>

          <?php else: ?>
            <li>
              <a class="dropdown-item" href="index.php?hal=level_list">
                <i class="bi bi-layers me-1"></i>Level
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="index.php?hal=studies_list">
                <i class="bi bi-mortarboard me-1"></i>Studies
              </a>
            </li>
          <?php endif; ?>

        </ul>
        </li>

        <?php if (!isset($_SESSION['MEMBER'])): ?>
        <li class="nav-item">
          <a class="nav-link <?= (isset($_GET['hal']) && $_GET['hal']=='login') ? 'active' : '' ?>" href="index.php?hal=login">
            <i class="bi bi-box-arrow-in-right me-1"></i>Login
          </a>
        </li>
        <?php else: ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-check me-1"></i>
            <?= htmlspecialchars($_SESSION['MEMBER']['username']) ?>
            <span class="badge bg-warning text-dark ms-1"><?= htmlspecialchars($_SESSION['MEMBER']['role']) ?></span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item text-danger" href="logout.php">
              <i class="bi bi-box-arrow-right me-1"></i>Logout
            </a></li>
          </ul>
        </li>
        <?php endif; ?>

      </ul>

      <form class="d-flex align-items-center gap-2" method="GET" action="index.php" role="search">
        <input
          class="form-control"
          type="text"
          name="keyword"
          value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>"
          placeholder="Search"
          aria-label="Search"
          style="min-width: 200px;"
        >
        <input type="hidden" name="hal" value="studies_public">
        <button class="btn btn-warning fw-bold text-dark px-3" type="submit">
          SEARCH
        </button>
      </form>

    </div>
  </div>
</nav>
