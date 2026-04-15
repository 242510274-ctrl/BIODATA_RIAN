<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />
  <title>SMK NEGERI 4 TASIKMALAYA</title>
</head>

<body>
  <!--navbar-->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="images/logo.png" alt="Logo" width="40" class="me-2">
      <span>SMK NEGERI 4 TASIKMALAYA</span>
    </a>

    <!-- Toggle button for mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar links -->
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="beranda.php">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="profil.php">Profil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="jurusan.php">Jurusan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="eskul.php">Ekstrakurikuler</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="galeri.php">Galeri</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
  <?php
  $ekstrakurikuler = [
    [
      "img" => "images/logopramuka.jpg",
      "alt" => "Pramuka",
      "title" => "Pramuka",
      "desc" => "Membentuk karakter disiplin, tanggung jawab, dan jiwa kepemimpinan."
    ],
    [
      "img" => "images/logopaskib.jpg",
      "alt" => "Paskibra",
      "title" => "Paskibra",
      "desc" => "Melatih kedisiplinan, kekompakan, dan cinta tanah air melalui baris-berbaris."
    ],
    [
      "img" => "images/logoirma.png",
      "alt" => "Irma",
      "title" => "Irma",
      "desc" => "Meningkatkan keimanan dan memperdalam pengetahuan agama Islam."
    ],
    [
      "img" => "images/logopd.jpg",
      "alt" => "Silat Perisai Diri",
      "title" => "Silat Perisai Diri",
      "desc" => "Mengajarkan seni bela diri, kedisiplinan, dan menjaga budaya bangsa."
    ],
    [
      "img" => "images/logopmr.jpg",
      "alt" => "PMR",
      "title" => "PMR",
      "desc" => "Palang Merah Remaja yang peduli kesehatan, kemanusiaan, dan pertolongan pertama."
    ],
    [
      "img" => "images/logoosis.png",
      "alt" => "Osis",
      "title" => "Osis",
      "desc" => "Organisasi siswa untuk melatih kepemimpinan, tanggung jawab, dan kreativitas."
    ],
  ];
  ?>

  <br>
  <div class="card bg-success text-dark my-4">
    <div class="card-body">
      <h5 class="card-title text-center">Ekstrakurikuler</h5>
      <p class="card-text text-center">Berbagai Ekstrakurikuler Yang Ada Di SMKN 4 Tasikmalaya</p>
    </div>
  </div>
  <div class="container my-5">
  <div class="row g-4">
    <?php foreach ($ekstrakurikuler as $item): ?>
      <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow-sm">
          <img src="<?= htmlspecialchars($item['img']) ?>" 
               class="card-img-top" 
               alt="<?= htmlspecialchars($item['alt']) ?>" 
               style="height: 120px; object-fit: contain;" />
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($item['title']) ?></h5>
            <p class="card-text"><?= htmlspecialchars($item['desc']) ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>






  <footer style="background:#111; color:white; padding:30px 50px;">
  <div style="display:flex; justify-content:space-between; flex-wrap:wrap;">
    
    
    <div>
      <h3>Hubungi Kami</h3>
      <p>SMKN 4 Tasikmalaya</p>
      <p>Jl Depok Kel. Sukamenak Kec. Purbaratu
Kota Tasikmalaya 46196.</p>
      <p>Email:  info@smkn4-tsm.sch.id</p>
      <p>Telp: 021-123456</p>
    </div>
    
    
   <div>
      <h3>Media Sosial</h3>
      <p> <i class="fa-brands fa-facebook"></i> <a href="https://www.facebook.com/SMKN4Admin?rdid=7JxlWRpAmKFbyumX&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2F1ADrCBYuM3%2F#">Facebook</a></p>
      <p> <i class="fa-brands fa-square-twitter"></i> <a href="https://twitter.com/4smkn">Twitter</a></p>
      <p> <i class="fa-brands fa-instagram"></i> <a href="https://www.instagram.com/smkn4tasikmalaya">Instagram</a></p>
      <p> <i class="fa-brands fa-youtube"></i> <a href="https://www.youtube.com/@SMKN4Tasikmalaya">YouTube</a></p>
    </div>
    
    
    <div>
      <h3>Link Eksternal</h3>
      <p><a href="#">Kemdikbud</a></p>
      <p><a href="#">BPS</a></p>
      <p><a href="#">Pemkot</a></p>
      <p><a href="#">Provinsi</a></p>
    </div>

  </div>
    <p style="text-align:center; margin-top:20px; font-size:14px;">
      © 2025. SMK Negeri 4 Tasikmalaya.
    </p>
  </div>


  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
    crossorigin="anonymous"></script>
</body>

</html>