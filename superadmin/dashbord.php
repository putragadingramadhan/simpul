<?php
$email      = $_SESSION['email'] ?? '';
$nama       = 'Anggota HMPS';
$departemen = '-';

if ($email != '') {
  $data = $db->sql("
    SELECT a.nama_anggota, d.nama_dept
    FROM user u
    LEFT JOIN anggota a ON u.nim = a.nim
    LEFT JOIN departemen d ON u.id_dept = d.id_dept
    WHERE u.alamat_email = '$email'
    LIMIT 1
  ");

  if (!empty($data)) {
    $nama       = $data[0]['nama_anggota'] ?? $email;
    $departemen = $data[0]['nama_dept'] ?? '-';
  }
}
?>

<main class="content reveal-cards">
  <div class="container-fluid p-0">

    <h1 class="h3 mb-1"><strong>Dashboard</strong> SuperAdmin HMPS</h1>
    <p class="text-muted mb-4">Selamat datang, <?= $nama ?>, <?= $departemen ?></p>

    <div class="row">

      <div class="col-12 col-md-6 col-xl-4">
        <div class="card">
          <div class="card-body">
            <div class="row">
              <div class="col mt-0">
                <h5 class="card-title text-uppercase text-muted">Jadwal Piket</h5>
              </div>
              <div class="col-auto">
                <div class="stat text-primary">
                  <i class="align-middle" data-lucide="calendar"></i>
                </div>
              </div>
            </div>
            <h1 class="mt-1 mb-3">-</h1>
            <div class="mb-0">
              <span class="text-muted">Jadwal piket sekretariat</span>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-6 col-xl-4">
        <div class="card">
          <div class="card-body">
            <div class="row">
              <div class="col mt-0">
                <h5 class="card-title text-uppercase text-muted">Kunci Sekre</h5>
              </div>
              <div class="col-auto">
                <div class="stat text-primary">
                  <i class="align-middle" data-lucide="key-round"></i>
                </div>
              </div>
            </div>
            <h1 class="mt-1 mb-3">-</h1>
            <div class="mb-0">
              <span class="text-muted">Status peminjaman kunci</span>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-6 col-xl-4">
        <div class="card">
          <div class="card-body">
            <div class="row">
              <div class="col mt-0">
                <h5 class="card-title text-uppercase text-muted">Inventaris</h5>
              </div>
              <div class="col-auto">
                <div class="stat text-primary">
                  <i class="align-middle" data-lucide="package"></i>
                </div>
              </div>
            </div>
            <h1 class="mt-1 mb-3">-</h1>
            <div class="mb-0">
              <span class="text-muted">Data barang inventaris</span>
            </div>
          </div>
        </div>
      </div>

    </div>

  </div>
</main>