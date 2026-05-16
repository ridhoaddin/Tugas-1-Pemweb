<div class="mb-3">
  <h4 class="text-primary fw-bold"><i class="bi bi-box-arrow-in-right me-2"></i>Login</h4>
  <hr>
</div>

<?php if (isset($_SESSION['login_error'])): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <i class="bi bi-exclamation-triangle me-2"></i><?= $_SESSION['login_error'] ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php unset($_SESSION['login_error']); endif; ?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white text-center">
        <h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i>Form Login</h5>
      </div>
      <div class="card-body p-4">
        <form method="POST" action="controller/memberController.php">
          <div class="mb-3">
            <label class="form-label fw-bold"><i class="bi bi-person me-1"></i>Username</label>
            <input type="text" class="form-control" name="username" placeholder="Masukkan username" required />
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold"><i class="bi bi-key me-1"></i>Password</label>
            <input type="password" class="form-control" name="password" placeholder="Masukkan password" required />
          </div>
          <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-box-arrow-in-right me-1"></i>Login
            </button>
            <a href="index.php" class="btn btn-outline-secondary">
              <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
          </div>
        </form>
      </div>
      <div class="card-footer text-center text-muted small">
      </div>
    </div>
  </div>
</div>
