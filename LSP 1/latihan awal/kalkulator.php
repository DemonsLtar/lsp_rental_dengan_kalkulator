<?php

$hasil = '';// variabel hasil dikosongkan dulu

if (isset($_POST['hitung'])) { //(isset(cek variable))

  $angka1 = $_POST['angka1'];
  $angka2 = $_POST['angka2'];
  $operator = $_POST['operator'];

  if ($operator == '+') {
    $hasil = $angka1 + $angka2;
  } elseif ($operator == '-') {
    $hasil = $angka1 - $angka2;
  } elseif ($operator == '*') {
    $hasil = $angka1 * $angka2;
  } elseif ($operator == '/') {
    if ($angka2 == 0) {
      $hasil = "Tidak bisa dibagi 0";
    } else {
      $hasil = $angka1 / $angka2;
    }
  } elseif ($operator == '%') {
    $hasil = ($angka1 / 100) * $angka2;
  }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator Gila</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="vh-100 d-flex justify-content-center align-items-center">
  <div class="card p-4 shadow" style="width: 320px;">

    <h5 class="text-center mb-3">Kalkulator Gila</h5>

    <form method="post">
      <input type="number" name="angka1" class="form-control mb-2" placeholder="Angka 1" required>

      <select name="operator" class="form-select mb-2">
        <option value="+">+</option>
        <option value="-">-</option>
        <option value="*">×</option>
        <option value="/">÷</option>
        <option value="%">%</option>
      </select>

      <input type="number" name="angka2" class="form-control mb-3" placeholder="Angka 2" required>

      <button type="submit" name="hitung" class="btn btn-primary w-100">
        Hitung
      </button>
    </form>

    <?php if ($hasil !== ''): ?>
      <div class="alert alert-info text-center mt-3 mb-0">
        Hasil: <strong><?= $hasil ?></strong>
      </div>
    <?php endif; ?>


</body>
</html>
