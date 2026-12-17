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

  date_default_timezone_set('Asia/Jakarta'); // set jamny

  // nilai default
  $piketHariIni = 'Belum ada jadwal';
  $pemegangKunci = 'Di Sekre ';
  $topBarang = [];

  $hariIni = date('l');
  //ambil data buat nampilin jadwal piket
  $resPiket = $db->sql("
    SELECT a.nama_anggota 
    FROM jadwal_piket jp
    LEFT JOIN anggota a ON jp.nim = a.nim 
    WHERE jp.tanggal_piket = CURDATE()
  ");
  if (!empty($resPiket)) {
    $daftarPiket = [];
    foreach ($resPiket as $rowPiket) {
      if (!empty($rowPiket['nama_anggota'])) {
        $daftarPiket[] = $rowPiket['nama_anggota'];
      }
    }
    if (!empty($daftarPiket)) {
      $piketHariIni = implode(', ', $daftarPiket);
    }
  }

  //megang kunci
  $resKunci = $db->sql("
    SELECT a.nama_anggota
    FROM kunci k
    LEFT JOIN anggota a ON k.nim = a.nim
    WHERE k.status = 'diambil'
    ORDER BY k.waktu_ambil DESC
    LIMIT 1
  ");
  if (!empty($resKunci) && !empty($resKunci[0]['nama_anggota'])) { //tampilkan jika ada yg ambil kunci
    $pemegangKunci = $resKunci[0]['nama_anggota'];
  }

  //inventaris top 5
  $topBarang = $db->sql("
    SELECT i.nama_barang, i.jumlah, i.satuan, i.kondisi, i.keterangan, d.nama_dept
    FROM inventaris i
    LEFT JOIN departemen d ON i.id_dept = d.id_dept
    ORDER BY i.jumlah DESC
    LIMIT 5
  ");
}
?>

<main class="content reveal-cards">
  <div class="container-fluid p-0">

    <!-- sapaan user -->
    <h1 class="h3 mb-1"><strong>Dashboard</strong> SuperAdmin HMPS</h1>
    <p class="text-muted mb-4">Selamat datang,  <strong> <?= $nama ?></strong>, Dept <?= $departemen ?></p>
    <!-- end sapaan user -->

    <!-- ringkasan -->
    <div class="row">

      <!-- jadwal piket  -->
      <div class="row">
        <div class="col-12 col-md-6">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title text-uppercase text-muted">Jadwal Piket</h5>
              <h4 class="mt-1 mb-2"><?= $piketHariIni ?></h4>
              <div class="mb-0">
                <span class="text-muted">Jadwal piket sekretariat hari ini</span>
              </div>
            </div>
          </div>
        </div>
        <!-- end piket -->

        <!-- kunci -->
        <div class="col-12 col-md-6">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title text-uppercase text-muted">Kunci Sekre</h5>
              <h4 class="mt-1 mb-2"><?= $pemegangKunci ?></h4>
              <div class="mb-0">
                <span class="text-muted">Status peminjaman kunci saat ini</span>
              </div>
            </div>
          </div>
        </div>
      </div> 
      <!-- end kunci -->

      <!-- inventaris -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h5 class="card-title mb-0">Ringkasan Barang di Sekretariat</h5>
            </div>
            <div class="table-responsive">
              <table class="table table-hover my-0">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Milik Dept</th>
                    <th>Nama Barang</th>
                    <th class="text-end">Jumlah</th>
                    <th>Satuan</th>
                    <th>Kondisi</th>
                    <th>Keterangan</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($topBarang)): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($topBarang as $barang): ?>
                      <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $barang['nama_dept'] ?? '-' ?></td>
                        <td><?= $barang['nama_barang'] ?? '-' ?></td>
                        <td class="text-end"><?= $barang['jumlah'] ?? 0 ?></td>
                        <td><?= $barang['satuan'] ?? '-' ?></td>
                        <td><?= $barang['kondisi'] ?? '-' ?></td>
                        <td><?= $barang['keterangan'] ?? '-' ?></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="7" class="text-center text-muted">Belum ada data inventaris</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <!-- end inventaris -->

    </div>
    

  </div>
</main>