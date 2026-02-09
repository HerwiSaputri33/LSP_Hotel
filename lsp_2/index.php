<?php

// DATA HARGA KAMAR
$kamars = [
  "Standart"  => 150000,
  "Deluxe"    => 250000,
  "Executive" => 350000
];

// AMBIL DATA FORM
$nama   = $_POST['nama'] ?? "";
$jk     = $_POST['jk'] ?? "";
$nik    = $_POST['nik'] ?? "";
$kamar  = $_POST['kamar'] ?? "";
$durasi = $_POST['durasi'] ?? "";
$breakfast = $_POST['breakfast'] ?? "";

// ambil harga kamar
$harga = $kamars[$kamar] ?? 0;

// VARIABEL
$total = 0;
$error = "";
$showResult = false;
$diskon = 0;

// TOMBOL HITUNG
if (isset($_POST['hitung'])) {

  if (!is_numeric($nik) || strlen($nik) != 16) {
    $error = "Nomor identitas harus 16 digit angka";
  } elseif (!is_numeric($durasi) || $durasi < 1) {
    $error = "Durasi menginap harus berupa angka";
  } else {
    $total = $harga * $durasi;

    if ($durasi > 3) {
      $diskon = 10;
      $total = $total * 0.9;
    }

    if ($breakfast == "ya") {
      $total += 80000;
    }
  }
}

// TOMBOL SIMPAN
if (isset($_POST['simpan'])) {

  if (!is_numeric($nik) || strlen($nik) != 16) {
    $error = "Nomor identitas harus 16 digit angka";
  } elseif (!is_numeric($durasi) || $durasi < 1) {
    $error = "Durasi menginap harus berupa angka";
  } else {
    $total = $harga * $durasi;

    if ($durasi > 3) {
      $diskon = 10;
      $total = $total * 0.9;
    }

    if ($breakfast == "ya") {
      $total += 80000;
    }

    $showResult = true;
  }
}

// TOMBOL CANCEL
if (isset($_POST['cancel'])) {
  header("Location: index.php");
  exit;
}
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>WeHotel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .card-img-top {
      height: 200px;
      object-fit: cover;
    }
  </style>
</head>

<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">WeHotel</a>
      <div class="navbar-nav ms-auto">
        <a class="nav-link" href="#paket">Paket</a>
        <a class="nav-link" href="#pesan">Pesan</a>
        <a class="nav-link" href="#tentang">Tentang Kami</a>
      </div>
    </div>
  </nav>

  <div style="margin-top:70px"></div>

  <!-- HERO -->
  <section class="bg-light py-5">
    <div class="container">
      <h1 class="fw-bold">Selamat Datang di WeHotel</h1>
      <p>Hotel nyaman, harga bersahabat</p>
      <a href="#pesan" class="btn btn-primary">Pesan Sekarang</a>
    </div>
  </section>

  <!-- PAKET KAMAR -->
  <section id="paket" class="py-5">
    <div class="container">
      <h2 class="text-center mb-4">Paket Kamar</h2>
      <div class="row">

        <div class="col-md-4 mb-4">
          <div class="card shadow h-100">
            <img src="img/photo-1505691938895-1758d7feb511.jpg" class="card-img-top">
            <div class="card-body text-center">
              <h4>Standart</h4>
              <p class="fw-bold">Rp 150.000 / malam</p>
            </div>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="card shadow h-100">
            <img src="img/photo-1611892440504-42a792e24d32.jpg" class="card-img-top">
            <div class="card-body text-center">
              <h4>Deluxe</h4>
              <p class="fw-bold">Rp 250.000 / malam</p>
            </div>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="card shadow h-100">
            <img src="img/photo-1590490360182-c33d57733427.jpg" class="card-img-top">
            <div class="card-body text-center">
              <h4>Executive</h4>
              <p class="fw-bold">Rp 350.000 / malam</p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- FORM PEMESANAN -->
  <section id="pesan" class="bg-primary bg-gradient py-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-7">

          <div class="card shadow">
            <div class="card-header text-center fw-bold">Form Pemesanan Hotel</div>
            <div class="card-body">

              <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
              <?php endif; ?>

              <form method="post">

                <label class="form-label">Nama Pemesan</label>
                <input type="text" name="nama" class="form-control" value="<?= $nama ?>">

                <label class="form-label mt-2">Jenis Kelamin</label>
                <div class="form-check">
                  <input type="radio" name="jk" value="Laki-laki" <?= ($jk == "Laki-laki") ? "checked" : "" ?>>
                  <label class="form-check-label">Laki-laki</label>
                </div>
                <div class="form-check mb-2">
                  <input type="radio" name="jk" value="Perempuan" <?= ($jk == "Perempuan") ? "checked" : "" ?>>
                  <label class="form-check-label">Perempuan</label>
                </div>

                <label class="form-label">Nomor Identitas</label>
                <input type="text" name="nik" class="form-control" value="<?= $nik ?>">

                <label class="form-label mt-2">Tipe Kamar</label>
                <select name="kamar" id="kamar" class="form-select">
                  <option value="">-- Pilih Kamar --</option>

                  <?php foreach ($kamars as $k => $h): ?>
                    <option value="<?= $k ?>" <?= ($kamar == $k) ? "selected" : "" ?>><?= $k ?></option>
                  <?php endforeach; ?>
                </select>

                <label class="form-label mt-2">Harga / Malam</label>
                <input type="text" id="harga" class="form-control" value="<?= number_format($harga, 0, ',', '.') ?>" readonly>

                <label class="form-label mt-2">Durasi Menginap (Hari)</label>
                <input type="number" name="durasi" class="form-control" value="<?= $durasi ?>">

                <div class="form-check mt-2">
                  <input type="checkbox" name="breakfast" value="ya" <?= ($breakfast == "ya") ? "checked" : "" ?>>
                  <label class="form-check-label">Breakfast (+80.000)</label>
                </div>

                <label class="form-label mt-2">Total Bayar</label>
                <input type="text" class="form-control" value="<?= number_format($total, 0, ',', '.') ?>" readonly>

                <div class="mt-3 d-flex gap-2">
                  <button name="hitung" class="btn btn-primary w-100">Hitung</button>
                  <button name="simpan" class="btn btn-success w-100">Simpan</button>
                  <button name="cancel" class="btn btn-danger w-100">Cancel</button>
                </div>

              </form>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- TENTANG KAMI -->
  <section id="tentang" class="py-5 bg-light">
    <div class="container text-center">
      <h2 class="fw-bold mb-3">Tentang Kami</h2>
      <p>WeHotel adalah hotel modern dengan pelayanan terbaik dan harga terjangkau.</p>

      <div class="card shadow-sm mt-3">
        <div class="card-body">
          <p><strong> Alamat:</strong> Jl. Ahmad Yani No. 123, Banjarmasin</p>
          <p><strong> Telp:</strong> 0812-3456-7890</p>
          <p><strong> Email:</strong> wehotel@gmail.com</p>
        </div>
      </div>
    </div>
  </section>

  <!-- HASIL -->
  <?php if ($showResult): ?>
    <section class="py-5">
      <div class="container">
        <div class="card shadow">
          <div class="card-body">
            <h4>Detail Pemesanan</h4>
            <p>Nama: <?= $nama ?></p>
            <p>NIK: <?= $nik ?></p>
            <p>Kamar: <?= $kamar ?></p>
            <p>Durasi: <?= $durasi ?> Hari</p>
            <p>Diskon: <?= $diskon ?>%</p>
            <h5>Total Bayar: Rp <?= number_format($total, 0, ',', '.') ?></h5>
          </div>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <script>
    const hargaKamar = {
      Standart: 150000,
      Deluxe: 250000,
      Executive: 350000
    };

    document.getElementById("kamar").addEventListener("change", function() {
      const harga = hargaKamar[this.value] || 0;
      document.getElementById("harga").value = harga.toLocaleString("id-ID");
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>