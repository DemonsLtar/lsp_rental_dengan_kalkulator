<?php
session_start();

$nama = $jk = $ktp = $tipe = $tanggal = "";
$durasi = "";
$harga = "";
$total = "";
$supir = false;

$errorKtp = "";
$errorDurasi = "";

/* CANCEL */
if (isset($_POST['cancel'])) {
  unset($_SESSION['pesanan']);
}

/* HITUNG / SIMPAN */
if (isset($_POST['hitung']) || isset($_POST['simpan'])) {

  $nama    = $_POST['nama'];
  $jk      = $_POST['jk'] ?? "";
  $ktp     = $_POST['ktp'];
  $tipe    = $_POST['tipe'];
  $tanggal = $_POST['tanggal'];
  $durasi  = $_POST['durasi'];
  $supir   = isset($_POST['supir']);

  if (!preg_match('/^[0-9]{16}$/', $ktp)) {
    $errorKtp = "Nomor KTP harus 16 digit";
  }

  if (!is_numeric($durasi) || $durasi <= 0) {
    $errorDurasi = "Durasi harus angka";
  }

  if ($tipe == "Fortuner") $harga = 800000;
  elseif ($tipe == "Creta") $harga = 500000;
  elseif ($tipe == "CRV") $harga = 600000;

  if ($errorKtp == "" && $errorDurasi == "") {
    $total = $harga * $durasi;

    if ($durasi > 3) $total *= 0.9;
    if ($supir) $total += 100000 * $durasi;

    if (isset($_POST['simpan'])) {
      $_SESSION['pesanan'] = compact(
        'nama','jk','ktp','tipe','tanggal','durasi','total'
      );
    }
  }
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Form Pemesanan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card">
<div class="card-header bg-dark text-white text-center">
<b>Form Pemesanan Mobil</b>
</div>

<div class="card-body">
<form method="post">

<input class="form-control mb-2" name="nama" placeholder="Nama Pemesan" value="<?= $nama ?>" required>

<div class="mb-2">
<input type="radio" name="jk" value="L" <?= $jk=="L"?'checked':'' ?>> Laki-laki
<input type="radio" name="jk" value="P" <?= $jk=="P"?'checked':'' ?>> Perempuan
</div>

<input class="form-control mb-1" name="ktp" placeholder="Nomor KTP" value="<?= $ktp ?>">
<small class="text-danger"><?= $errorKtp ?></small>

<select name="tipe" class="form-select mt-2">
<option value="">Pilih Mobil</option>
<option <?= $tipe=="Fortuner"?'selected':'' ?>>Fortuner</option>
<option <?= $tipe=="Creta"?'selected':'' ?>>Creta</option>
<option <?= $tipe=="CRV"?'selected':'' ?>>CRV</option>
</select>

<input class="form-control mt-2" placeholder="Harga Mobil" value="<?= $harga ? number_format($harga) : '' ?>" readonly>

<input type="date" name="tanggal" class="form-control mt-2" value="<?= $tanggal ?>">

<input class="form-control mt-2" name="durasi" placeholder="Durasi (hari)" value="<?= $durasi ?>">
<small class="text-danger"><?= $errorDurasi ?></small>

<div class="form-check mt-2">
<input type="checkbox" name="supir" class="form-check-input" <?= $supir?'checked':'' ?>>
<label class="form-check-label">Dengan Supir (+100.000/hari)</label>
</div>

<input class="form-control mt-2" value="<?= $total ? number_format($total) : 'Total Harga' ?>" readonly>

<div class="mt-3 d-flex gap-2">
<button name="hitung" class="btn btn-primary">Hitung</button>
<button name="simpan" class="btn btn-success">Simpan</button>
<button name="cancel" class="btn btn-danger">Cancel</button>
<a href="rental.php" class="btn btn-secondary">Back</a>
</div>

</form>

</div>
</div>

<?php if (isset($_SESSION['pesanan']['nama'])): ?>

<div class="card mt-4">
<div class="card-body">
<h5>Data Pemesanan</h5>
<p>Nama: <?= $_SESSION['pesanan']['nama'] ?></p>
<p>Mobil: <?= $_SESSION['pesanan']['tipe'] ?></p>
<p>Durasi: <?= $_SESSION['pesanan']['durasi'] ?> hari</p>
<p><b>Total: Rp <?= number_format($_SESSION['pesanan']['total']) ?></b></p>
</div>
</div>
<?php endif; ?>

</div>
</body>
</html>
