<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"/>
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
    <!--isi-->
    <div class="card bg-dark text-white border-0">
  <img src="images/fotoguru1.jpg" class="card-img" alt="Background" style="height: 890px; object-fit: cover;">
  <div class="card-img-overlay d-flex align-items-center justify-content-center text-center">
    <h1 class="card-title display-4 fw-bold p-3 rounded">
      Selamat Datang di Website SMK NEGERI 4 TASIKMALAYA
    </h1>
  </div>
</div>
    <!--jurusan-->
    <?php
  $jurusan = [
    [
      "img" => "images/pplg.png",
      "alt" => "Rekayasa Perangkat Lunak",
      "name" => "Rekayasa Perangkat Lunak"
    ],
    [
      "img" => "images/tjkt.png",
      "alt" => "Teknik Komputer Jaringan",
      "name" => "Teknik Komputer Jaringan"
    ],
    [
      "img" => "images/dkv.png",
      "alt" => "Desain Komunikasi Visual",
      "name" => "Desain Komunikasi Visual"
    ],
    [
      "img" => "images/toi.png",
      "alt" => "Teknik Otomasi Industri",
      "name" => "Teknik Otomasi Industri"
    ],
    [
      "img" => "images/tbsm.png",
      "alt" => "Teknik Sepeda Motor",
      "name" => "Teknik Sepeda Motor"
    ],
  ];
  ?>
  <div class="card bg-success text-dark my-4">
    <div class="card-body">
      <h5 class="card-title text-center">Jurusan</h5>
      <p class="card-text text-center">Berbagai Jurusan Yang Ada Di SMK NEGERI 4 TASIKMALAYA</p>
    </div>
  </div>
  <div class="container my-5">
  <div class="row g-2">
    <?php foreach ($jurusan as $item): ?>
      <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow-sm">
          <img src="<?= htmlspecialchars($item['img']) ?>" 
              class="card-img-top" 
              alt="<?= htmlspecialchars($item['alt']) ?>" 
              style="height: 150px; object-fit: contain;" />
          <div class="card-body">
            <p><?= htmlspecialchars($item['name']) ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

  <!--galeri-->
  <?php
  $galeri = [
    ["src" => "images/kegiatan5.jpg", "alt" => "..."],
    ["src" => "images/kegiatan2.JPG", "alt" => "..."],
    ["src" => "images/kegiatan3.JPG", "alt" => "..."],
    ["src" => "images/kegiatan4.JPG", "alt" => "..."],
    ["src" => "images/kegiatan9.JPG", "alt" => "..."],
    ["src" => "images/kegiatan10.JPG", "alt" => "..."],
    ["src" => "images/kegiatan11.jpg", "alt" => "..."],
    ["src" => "images/kegiatan12.jpg", "alt" => "..."],
  ];
  ?>
  <div class="card bg-success text-dark my-4">
    <div class="card-body">
      <h5 class="card-title text-center">Galeri</h5>
      <p class="card-text text-center">Foto Dokumentasi Kegiatan</p>
    </div>
  </div>
  <div class="container my-5">
    <div class="row g-4">
      <?php foreach ($galeri as $foto): ?>
        <div class="col-md-6 col-lg-3">
          <div class="card h-100 shadow-sm">
            <img src="<?= htmlspecialchars($foto['src']) ?>" class="card-img-top" alt="<?= htmlspecialchars($foto['alt']) ?>" />
            <div class="card-body">
              <!-- Jika ingin menambahkan keterangan bisa ditaruh di sini -->
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <!--Informasi Jumlah Guru dan Siswa-->
      <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Data Statistika 📊</h2>
            </div>
            <div class="row text-center">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="p-4 bg-white rounded shadow-sm">
                        <i class="bi bi-journal-check display-4 text-primary"></i>
                        <h3 class="mt-3 display-4 fw-bold">1716</h3>
                        <p class="text-muted fs-5 mb-0">Jumlah Siswa</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="p-4 bg-white rounded shadow-sm">
                        <i class="bi bi-people-fill display-4 text-primary"></i>
                        <h3 class="mt-3 display-4 fw-bold">34</h3>
                        <p class="text-muted fs-5 mb-0">Juimlah Rombel</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="p-4 bg-white rounded shadow-sm">
                        <i class="bi bi-clock-history display-4 text-primary"></i>
                        <h3 class="mt-3 display-4 fw-bold">60</h3>
                        <p class="text-muted fs-5 mb-0">Jumlah Guru</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="p-4 bg-white rounded shadow-sm">
                        <i class="bi bi-award-fill display-4 text-primary"></i>
                        <h3 class="mt-3 display-4 fw-bold">10</h3>
                        <p class="text-muted fs-5 mb-0">Jumlah Tenaga Administrasi</p>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- === BERITA TERBARU === -->
<div class="container-fluid pt-5 pb-5">
  <div class="container">
    <div class="section-title text-center"><h3>Berita Terbaru</h3></div>
    <div class="row g-4">
      <?php
        $berita = [
          ['judul' => 'Sinergi Bagi Negeri, DAM Kerjasama dengan SMKN 4 Tasikmalaya Terapkan KTBSM Sepeda Motor Astra Honda.', 'link' => 'berita-detail.php?id=1'],
          ['judul' => 'SMKN 4 Tasikmalaya Terapkan Aturan Ketat Terhadap Kendaraan Bermotor.', 'link' => 'berita-detail.php?id=2'],
          ['judul' => 'PT Daya Adicipta Motora (DAM) meresmikan kurikulum Teknik & Bisnis Sepeda Motor (KTBSM) Astra Honda di SMK Negeri 4 Kota Tasikmalaya.', 'link' => 'berita-detail.php?id=3'],
        ];

        foreach ($berita as $b) {
          echo '
          <div class="col-md-4">
            <div class="card h-100 shadow-sm">
              <div class="card-body d-flex flex-column">
                <div class="flex-grow-1">
                  <h5 class="card-title">' . htmlspecialchars($b['judul']) . '</h5>
                </div>
                <a href="' . htmlspecialchars($b['link']) . '" class="btn btn-primary mt-auto">Lihat Detail</a>
              </div>
            </div>
          </div>';
        }
      ?>
    </div>
  </div>
</div>
<footer style="background:#111; color:white; padding:30px 50px;">
  <div style="display:flex; justify-content:space-between; flex-wrap:wrap;">
    
    
    <div>
      <h3>Hubungi Kami</h3>
      <p>SMKN 4 Tasikmalaya</p>
      <p>Jl Depok Kel. Sukamenak Kec. Purbaratu Kota Tasikmalaya 46196.</p>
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
      crossorigin="anonymous"
    ></script>
  </body>
</html>