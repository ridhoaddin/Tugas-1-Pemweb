<?php
$dsn = 'mysql:dbname=db_portfolio;host=localhost;port=3306';
$user = 'root';
$password = '';

try {
    $dbh = new PDO($dsn, $user, $password);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo '<div class="alert alert-danger m-3">Koneksi database gagal: ' . $e->getMessage() . '</div>';
    exit;
}
?>
