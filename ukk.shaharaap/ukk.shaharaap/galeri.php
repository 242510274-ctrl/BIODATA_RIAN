<?php
// Data Galeri
$galeri = [
  ["src" => "images/kegiatan5.jpg", "alt" => "Kegiatan 1"],
  ["src" => "images/kegiatan2.JPG", "alt" => "Kegiatan 2"],
  ["src" => "images/kegiatan3.JPG", "alt" => "Kegiatan 3"],
  ["src" => "images/kegiatan4.JPG", "alt" => "Kegiatan 4"],
  ["src" => "images/kegiatan9.JPG", "alt" => "Kegiatan 5"],
  ["src" => "images/kegiatan10.JPG", "alt" => "Kegiatan 6"],
  ["src" => "images/kegiatan11.jpg", "alt" => "Kegiatan 7"],
  ["src" => "images/kegiatan12.jpg", "alt" => "Kegiatan 8"],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Galeri | SMK NEGERI 4 TASIKMALAYA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="images/logo.png" alt="Logo" width="40" class="me-2">
      <span>SMK NEGERI 4 TASIKMALAYA</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="beranda.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="profil.php">Profil</a></li>
        <li class="nav-item"><a class="nav-link" href="jurusan.php">Jurusan</a></li>
        <li class="nav-item"><a class="nav-link" href="eskul.php">Ekstrakurikuler</a></li>
        <li class="nav-item"><a class="nav-link active" href="galeri.php">Galeri</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Section Galeri -->
<div class="card bg-success text-dark my-4">
  <div class="card-body text-center">
    <h5 class="card-title">Galeri</h5>
    <p class="card-text">Foto Dokumentasi Kegiatan</p>
  </div>
</div>

<div class="container my-5">
  <div class="row g-4">
    <?php foreach ($galeri as $foto): ?>
      <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow-sm">
          <img src="<?= htmlspecialchars($foto['src']) ?>" alt="<?= htmlspecialchars($foto['alt']) ?>" class="card-img-top" style="height:200px; object-fit:cover;">
          <div class="card-body text-center">
            <small><?= htmlspecialchars($foto['alt']) ?></small>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Footer -->
<footer style="background:#111; color:white; padding:30px 50px;">
  <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">

    <!-- Kontak -->
    <div>
      <h3>Hubungi Kami</h3>
      <p>SMKN 4 Tasikmalaya</p>
      <p>Jl Depok, Kel. Sukamenak, Kec. Purbaratu, Kota Tasikmalaya 46196</p>
      <p>Email: info@smkn4-tsm.sch.id</p>
      <p>Telp: 021-123456</p>
    </div>

    <!-- Media Sosial -->
    <div>
      <h3>Media Sosial</h3>
      <p><i class="fab fa-facebook"></i> <a href="https://www.facebook.com/SMKN4Admin" target="_blank">Facebook</a></p>
      <p><i class="fab fa-twitter"></i> <a href="https://twitter.com/4smkn" target="_blank">Twitter</a></p>
      <p><i class="fab fa-instagram"></i> <a href="https://www.instagram.com/smkn4tasikmalaya" target="_blank">Instagram</a></p>
      <p><i class="fab fa-youtube"></i> <a href="https://www.youtube.com/@SMKN4Tasikmalaya" target="_blank">YouTube</a></p>
    </div>

    <!-- Link Eksternal -->
    <div>
      <h3>Link Eksternal</h3>
      <p><a href="#">Kemdikbud</a></p>
      <p><a href="#">BPS</a></p>
      <p><a href="#">Pemkot</a></p>
      <p><a href="#">Provinsi</a></p>
    </div>

  </div>
  <p style="text-align:center; margin-top:20px; font-size:14px;">
    © 2025 SMK Negeri 4 Tasikmalaya.
  </p>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
