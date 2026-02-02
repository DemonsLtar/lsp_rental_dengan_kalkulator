<?php
$travel = [
  "Paket A" => 60000,
  "Paket B" => 70000,
  "Paket C" => 80000
];

function rupiah($angka){
  return "Rp " . number_format($angka, 0, ',', '.');
}

/* AMBIL DATA */
$notransaksi = $_POST['notransaksi'] ?? '';
$nama        = $_POST['nama'] ?? '';
$tanggal     = $_POST['tanggal'] ?? date('Y-m-d');
$pilihpaket  = $_POST['pilihpaket'] ?? '';
$jumlahpaket = $_POST['jumlahpaket'] ?? 0;
$tambahan    = $_POST['tambahan'] ?? 0;
$pembayaran  = $_POST['pembayaran'] ?? 0;

$hargapaket = $travel[$pilihpaket] ?? 0;
$totalharga = 0;
$kembalian  = 0;

if($_SERVER['REQUEST_METHOD'] == 'POST'){
  
}
/* HITUNG TOTAL */
if (isset($_POST['hitungtotal']) || isset($_POST['hitungkembalian']) || isset($_POST['simpan'])) {
  $totalharga = ($hargapaket * $jumlahpaket) + $tambahan;
}

/* HITUNG KEMBALIAN */
if (isset($_POST['hitungkembalian']) || isset($_POST['simpan'])) {
  $kembalian = $pembayaran - $totalharga;
}

if(isset($_POST['simpan'])){
  // Simpan data transaksi ke database atau file (kode penyimpanan tidak disertakan di sini)
  echo "<script>alert('Data transaksi berhasil disimpan!');</script>";
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Form Transaksi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-4">
  <div class="card shadow-sm">
    <div class="card-header fw-semibold">Transaksi</div>

    <div class="card-body">
      <form method="POST">

        <!-- BARIS 1 -->
        <div class="row g-3">
          <div class="col-md-6">
            <label>No Transaksi</label>
            <input type="text" name="notransaksi" class="form-control" value="<?= $notransaksi ?>" required>
          </div>
          <div class="col-md-6">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>" required>
          </div>
        </div>

        <!-- BARIS 2 -->
        <div class="row g-3 mt-1">
          <div class="col-md-6">
            <label>Nama Customer</label>
            <input type="text" name="nama" class="form-control" value="<?= $nama ?>" required>
          </div>

          <div class="col-md-6">
            <label>Pilih Paket</label>
            <select name="pilihpaket" class="form-select" onchange="this.form.submit()" required>
              <option value="">- Pilih Paket -</option>
              <?php foreach ($travel as $paket => $harga): ?>
                <option value="<?= $paket ?>" <?= ($pilihpaket == $paket) ? 'selected' : '' ?>>
                  <?= $paket ?>
                </option>
              <?php endforeach ?>
            </select>
          </div>
        </div>

        <!-- BARIS 3 -->
        <div class="row g-3 mt-1">
          <div class="col-md-4">
            <label>Harga</label>
            <input type="text" class="form-control" value="<?= rupiah($hargapaket) ?>" readonly>
          </div>

          <div class="col-md-4">
            <label>Jumlah Paket</label>
            <input type="number" name="jumlahpaket" class="form-control" value="<?= $jumlahpaket ?>">
          </div>

          <div class="col-md-4">
            <label>Tambahan</label>
            <div class="border rounded p-2">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="tambahan" value="0" <?= $tambahan == 0 ? 'checked' : '' ?>>
                <label class="form-check-label">Tidak Ada</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="tambahan" value="5000" <?= $tambahan == 5000 ? 'checked' : '' ?>>
                <label class="form-check-label">Fotografer</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="tambahan" value="10000" <?= $tambahan == 10000 ? 'checked' : '' ?>>
                <label class="form-check-label">Drone</label>
              </div>
            </div>
          </div>
        </div>

        <!-- PEMBAYARAN -->
        <div class="mt-3">
          <label>Pembayaran</label>
          <input type="number" name="pembayaran" class="form-control" value="<?= $pembayaran ?>">
        </div>

        <!-- TOMBOL -->
        <div class="d-flex gap-2 mt-4">
          <button type="submit" name="hitungtotal" class="btn btn-primary">Hitung Total</button>
          <button type="submit" name="hitungkembalian" class="btn btn-success">Hitung Kembalian</button>
          <button type="submit" name="simpan" class="btn btn-danger ms-auto">Simpan</button>
        </div>

        <!-- HASIL -->
        <div class="row mt-4">
          <div class="col-md-6">
            <div class="alert alert-primary">
              <strong>Total Harga</strong>
              <input type="text" class="form-control mt-1" value="<?= rupiah($totalharga) ?>" readonly>
            </div>
          </div>
          <div class="col-md-6">
            <div class="alert alert-success">
              <strong>Kembalian</strong>
              <input type="text" class="form-control mt-1" value="<?= rupiah($kembalian) ?>" readonly>
            </div>
          </div>
        </div>

      </form>
    </div>
  </div>
</div>

</body>
</html>
