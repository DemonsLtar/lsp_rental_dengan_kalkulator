<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Nusantara Trip</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  background:#f1f5f9;
}

/* NAVBAR */
.navbar{
  background:#ffffff;
  border-bottom:1px solid #e2e8f0;
}

/* HERO */
.hero{
  background:#ffffff;
  padding:80px 0;
}
.hero-box{
  background:#e0f2fe;
  border-radius:28px;
  padding:50px;
}
.hero-box h1{
  font-weight:700;
}

/* CARD */
.card-paket{
  border:none;
  border-radius:22px;
}
.card-paket img{
  height:190px;
  object-fit:cover;
}
.card-paket:hover{
  box-shadow:0 12px 30px rgba(0,0,0,.08);
  transform:translateY(-4px);
  transition:.2s;
}

/* VIDEO */
.video-wrap{
  border-radius:26px;
  overflow:hidden;
  box-shadow:0 20px 40px rgba(0,0,0,.12);
}

/* FOOTER */
footer{
  background:#ffffff;
  border-top:1px solid #e2e8f0;
  color:#64748b;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">
<div class="container">
  <a class="navbar-brand fw-bold" href="#">Nusantara Trip</a>
  <div class="ms-auto">
    <a href="transaksi.php" class="btn btn-outline-primary btn-sm">
      Transaksi
    </a>
  </div>
</div>
</nav>

<!-- HERO -->
<section class="hero">
<div class="container">
  <div class="hero-box">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <h1 class="mb-3">
          Sistem Travel<br>Yang Rapi & Nyaman
        </h1>
        <p class="text-muted fs-5">
          Pilih paket perjalanan, lanjut ke transaksi,
          semua tersusun jelas dan mudah dipahami.
        </p>
        <a href="#paket" class="btn btn-primary btn-lg">
          Lihat Paket
        </a>
      </div>
      <div class="col-lg-6">
        <img
          src="https://images.unsplash.com/photo-1501785888041-af3ef285b470"
          class="img-fluid rounded-4">
      </div>
    </div>
  </div>
</div>
</section>

<!-- PAKET -->
<section id="paket" class="py-5">
<div class="container">
  <div class="text-center mb-4">
    <h2 class="fw-bold">Paket Perjalanan</h2>
    <p class="text-muted">Harga otomatis sinkron ke sistem transaksi</p>
  </div>

  <div class="row g-4">

    <div class="col-md-4">
      <div class="card card-paket h-100 shadow-sm">
        <img src="https://images.unsplash.com/photo-1528127269322-539801943592" class="card-img-top">
        <div class="card-body">
          <h5 class="fw-bold">Paket A</h5>
          <p class="text-muted small">Trip singkat & praktis</p>
          <div class="fw-semibold mb-3">Rp 60.000</div>
          <a href="transaksi.php?paket=Paket A" class="btn btn-outline-primary w-100">
            Pilih Paket
          </a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card card-paket h-100 shadow-sm border-primary">
        <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee" class="card-img-top">
        <div class="card-body">
          <h5 class="fw-bold">Paket B</h5>
          <p class="text-muted small">Favorit & seimbang</p>
          <div class="fw-semibold mb-3">Rp 70.000</div>
          <a href="transaksi.php?paket=Paket B" class="btn btn-primary w-100">
            Pilih Paket
          </a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card card-paket h-100 shadow-sm">
        <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800" class="card-img-top">
        <div class="card-body">
          <h5 class="fw-bold">Paket C</h5>
          <p class="text-muted small">Lengkap & nyaman</p>
          <div class="fw-semibold mb-3">Rp 80.000</div>
          <a href="transaksi.php?paket=Paket C" class="btn btn-outline-primary w-100">
            Pilih Paket
          </a>
        </div>
      </div>
    </div>

  </div>
</div>
</section>

<!-- VIDEO -->
<section class="py-5 bg-light">
<div class="container">
  <div class="row align-items-center g-4">
    <div class="col-md-6">
      <h3 class="fw-bold">Gambaran Perjalanan</h3>
      <p class="text-muted">
        Video dokumentasi sebagai preview destinasi
        dan layanan perjalanan.
      </p>
    </div>
    <div class="col-md-6">
      <div class="video-wrap">
        <div class="ratio ratio-16x9">
          <iframe src="https://www.youtube.com/embed/Scxs7L0vhZ4" allowfullscreen></iframe>
        </div>
      </div>
    </div>
  </div>
</div>
</section>

<!-- FOOTER -->
<footer class="py-4">
<div class="container text-center small">
  © <?= date('Y') ?> Nusantara Trip — Sistem Travel Terintegrasi
</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
