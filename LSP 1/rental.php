<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rental Mobil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">Rental Mobil</a>
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#produk">Produk</a></li>
        <li class="nav-item"><a class="nav-link" href="#harga">Daftar Harga</a></li>
        <li class="nav-item"><a class="nav-link" href="#tentang">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link" href="form.php">Pesan</a></li>
      </ul>
    </div>
  </nav>

  <!-- PRODUK -->
  <section id="produk" class="container mt-5">
    <h3 class="mb-3">Produk</h3>
    <div class="row g-3">

      <div class="col-md-4">
        <a href="form.php" class="text-decoration-none text-dark">
          <div class="card h-100">
            <img src="fortuner.jpg" class="card-img-top">
            <div class="card-body text-center">
              <h5>Fortuner</h5>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="form.php" class="text-decoration-none text-dark">
          <div class="card h-100">
            <img src="creta.jpg" class="card-img-top">
            <div class="card-body text-center">
              <h5>Creta</h5>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="form.php" class="text-decoration-none text-dark">
          <div class="card h-100">
            <img src="crv.avif" class="card-img-top">
            <div class="card-body text-center">
              <h5>CRV</h5>
            </div>
          </div>
        </a>
      </div>

    </div>
  </section>


  <!-- DAFTAR HARGA -->
  <section id="harga" class="container mt-5">
    <h3 class="mb-3">Daftar Harga</h3>
    <table class="table table-bordered">
      <thead class="table-dark">
        <tr><th>Mobil</th><th>Harga / Hari</th></tr>
      </thead>
      <tbody>
        <tr><td>Fortuner</td><td>Rp 800.000</td></tr>
        <tr><td>Creta</td><td>Rp 500.000</td></tr>
        <tr><td>CRV</td><td>Rp 600.000</td></tr>
      </tbody>
    </table>
  </section>

  <!-- TENTANG -->
  <section id="tentang" class="container mt-5">
    <h3 class="mb-3">Tentang Kami</h3>
    <p>Kami adalah jasa rental mobil yang berlokasi di Jakarta.</p>
    <ul>
      <li>Alamat : Jl. Contoh No. 123</li>
      <li>Telp : 0812-3456-7890</li>
      <li>Email : rentalmobil@email.com</li>
    </ul>
  </section>

</body>
</html>
