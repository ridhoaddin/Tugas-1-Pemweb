<?php
session_start();

$hal = $_GET['hal'] ?? 'home';

$protected = ['level_list','level_form','studies_list','studies_form','studies_detail'];

if (in_array($hal, $protected) && !isset($_SESSION['MEMBER'])) {
    header('Location: index.php?hal=login');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Portofolio - Ridho Addin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/flatly/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <style>
    body { background-color: #ecf0f1; }
    .carousel-item img { height: 350px; object-fit: cover; }
  </style>
</head>
<body>
  <?php
    include_once 'koneksi.php';
    include_once 'models/Member.php';
    include_once 'models/Level.php';
    include_once 'models/Studies.php';
  ?>

  <div class="container-fluid px-0">

    <div class="row g-0">
      <div class="col-md-12">
        <?php include_once 'header.php'; ?>
      </div>
    </div>

    <div class="row g-0">
      <div class="col-md-12">
        <?php include_once 'menu.php'; ?>
      </div>
    </div>

    <div class="container mt-4">
      <div class="row">

        <div class="col-md-3">
          <?php include_once 'sidebar.php'; ?>
        </div>

        <div class="col-md-9">
          <?php
          if (isset($_GET['hal'])) {
            $hal = basename($_GET['hal']);
            $allowed = [
            'home',
            'about',
            'contact',
            'login',
            'level_list',
            'level_form',
            'studies_list',
            'studies_form',
            'studies_detail',
            'level_public', 
            'studies_public',
          ];
            if (in_array($hal, $allowed)) {
              include_once $hal . '.php';
            } else {
              include_once 'home.php';
            }
          } else {
            include_once 'home.php';
          }
          ?>
        </div>
      </div>
    </div>

    <div class="row g-0 mt-4">
      <div class="col-md-12">
        <?php include_once 'footer.php'; ?>
      </div>
    </div>

  </div>

  <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
