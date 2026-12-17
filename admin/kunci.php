<?php
// === MULAI LOGIKA KUNCI ADMIN ===
$email = $_SESSION['email'] ?? '';
$tcari = $_POST['tcari'] ?? '';
$pesan = '';
$tipePesan = '';

$safeEmail = addslashes($email);
$adminData = $db->sql("
  SELECT id_user, id_dept, role
  FROM user
  WHERE alamat_email = '{$safeEmail}'
  LIMIT 1
");

$idDeptAdmin = !empty($adminData) ? (int) ($adminData[0]['id_dept'] ?? 0) : 0;
$roleAdmin   = $adminData[0]['role'] ?? '';

$daftarAnggotaDept = [];
if ($roleAdmin === 'admin' && $idDeptAdmin > 0) {
  $daftarAnggotaDept = $db->sql("
    SELECT nim, nama_anggota, jabatan
    FROM anggota
    WHERE id_dept = {$idDeptAdmin}
    ORDER BY nama_anggota ASC
  ");
}

$cekAktif = $db->sql("
  SELECT k.id_riwayat, k.nim, k.waktu_ambil, a.nama_anggota, d.nama_dept
  FROM kunci k
  LEFT JOIN anggota a ON k.nim = a.nim
  LEFT JOIN departemen d ON a.id_dept = d.id_dept
  WHERE k.status = 'diambil'
  ORDER BY k.id_riwayat DESC
  LIMIT 1
");
$kunciSedangDiambil = !empty($cekAktif);
$infoPemegangAktif  = $kunciSedangDiambil ? $cekAktif[0] : null;

$editId        = isset($_GET['ubah']) ? (int) $_GET['ubah'] : 0;
$dataEditKunci = null;

if ($editId > 0 && $roleAdmin === 'admin' && $idDeptAdmin > 0) {
  $cekEdit = $db->sql("
    SELECT k.id_riwayat, k.nim, k.waktu_ambil, k.waktu_kembali, k.status, a.id_dept
    FROM kunci k
    INNER JOIN anggota a ON k.nim = a.nim
    WHERE k.id_riwayat = {$editId} AND a.id_dept = {$idDeptAdmin}
    LIMIT 1
  ");
  if (!empty($cekEdit)) {
    $dataEditKunci = $cekEdit[0];
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_tambah'])) {
  if ($roleAdmin !== 'admin' || $idDeptAdmin <= 0) {
    $pesan = 'Akses ditolak atau departemen akun tidak valid.';
    $tipePesan = 'danger';
  } elseif ($kunciSedangDiambil) {
    $pesan = 'Kunci sedang diambil dan belum dikembalikan. Tidak bisa menambah pemegang kunci baru.';
    $tipePesan = 'warning';
  } else {
    $nimPeminjam = trim($_POST['nim'] ?? '');
    $waktuAmbil  = trim($_POST['waktu_ambil'] ?? '');

    $cekAnggotaDept = $db->sql("
      SELECT nim
      FROM anggota
      WHERE nim = '" . addslashes($nimPeminjam) . "' AND id_dept = {$idDeptAdmin}
      LIMIT 1
    ");

    if ($nimPeminjam === '' || empty($cekAnggotaDept)) {
      $pesan = 'Peminjam harus dipilih dari anggota departemen Anda.';
      $tipePesan = 'danger';
    } elseif ($waktuAmbil === '') {
      $pesan = 'Waktu ambil wajib diisi.';
      $tipePesan = 'warning';
    } else {
      $waktuAmbilSql = str_replace('T', ' ', $waktuAmbil);
      if (strlen($waktuAmbilSql) === 16) {
        $waktuAmbilSql .= ':00';
      }

      $sNim   = addslashes($nimPeminjam);
      $sAmbil = addslashes($waktuAmbilSql);

      $db->sql("
        INSERT INTO kunci (nim, waktu_ambil, waktu_kembali, status)
        VALUES ('{$sNim}', '{$sAmbil}', NULL, 'diambil')
      ");

      $pesan = 'Riwayat peminjaman kunci berhasil ditambahkan.';
      $tipePesan = 'success';

      $cekAktif = $db->sql("
        SELECT k.id_riwayat, k.nim, k.waktu_ambil, a.nama_anggota, d.nama_dept
        FROM kunci k
        LEFT JOIN anggota a ON k.nim = a.nim
        LEFT JOIN departemen d ON a.id_dept = d.id_dept
        WHERE k.status = 'diambil'
        ORDER BY k.id_riwayat DESC
        LIMIT 1
      ");
      $kunciSedangDiambil = !empty($cekAktif);
      $infoPemegangAktif  = $kunciSedangDiambil ? $cekAktif[0] : null;
    }
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_ubah'])) {
  $idRiwayatUbah = (int) ($_POST['id_riwayat'] ?? 0);

  if ($roleAdmin !== 'admin' || $idDeptAdmin <= 0) {
    $pesan = 'Akses ditolak.';
    $tipePesan = 'danger';
  } else {
    $cekMilik = $db->sql("
      SELECT k.id_riwayat
      FROM kunci k
      INNER JOIN anggota a ON k.nim = a.nim
      WHERE k.id_riwayat = {$idRiwayatUbah} AND a.id_dept = {$idDeptAdmin}
      LIMIT 1
    ");

    if (empty($cekMilik)) {
      $pesan = 'Anda hanya bisa mengubah riwayat kunci milik anggota departemen sendiri.';
      $tipePesan = 'danger';
    } else {
      $nimPeminjam  = trim($_POST['nim'] ?? '');
      $statusBaru   = $_POST['status'] ?? 'diambil';
      $waktuAmbil   = trim($_POST['waktu_ambil'] ?? '');
      $waktuKembali = trim($_POST['waktu_kembali'] ?? '');

      $cekAnggotaDept = $db->sql("
        SELECT nim
        FROM anggota
        WHERE nim = '" . addslashes($nimPeminjam) . "' AND id_dept = {$idDeptAdmin}
        LIMIT 1
      ");

      $bentrokDiambil = false;
      if ($statusBaru === 'diambil') {
        $cekBentrok = $db->sql("
          SELECT id_riwayat
          FROM kunci
          WHERE status = 'diambil' AND id_riwayat != {$idRiwayatUbah}
          LIMIT 1
        ");
        $bentrokDiambil = !empty($cekBentrok);
      }

      if ($nimPeminjam === '' || empty($cekAnggotaDept)) {
        $pesan = 'Peminjam harus berasal dari anggota departemen Anda.';
        $tipePesan = 'danger';
      } elseif ($bentrokDiambil) {
        $pesan = 'Sudah ada kunci lain yang berstatus diambil.';
        $tipePesan = 'warning';
      } elseif (!in_array($statusBaru, ['diambil', 'dikembalikan'], true)) {
        $pesan = 'Status tidak valid.';
        $tipePesan = 'danger';
      } else {
        $waktuAmbilSql = str_replace('T', ' ', $waktuAmbil);
        if (strlen($waktuAmbilSql) === 16) {
          $waktuAmbilSql .= ':00';
        }

        if ($statusBaru === 'dikembalikan') {
          if ($waktuKembali === '') {
            $waktuKembaliSql = date('Y-m-d H:i:s');
          } else {
            $waktuKembaliSql = str_replace('T', ' ', $waktuKembali);
            if (strlen($waktuKembaliSql) === 16) {
              $waktuKembaliSql .= ':00';
            }
          }
          $kembaliPart = "'" . addslashes($waktuKembaliSql) . "'";
        } else {
          $kembaliPart = "NULL";
        }

        $sNim   = addslashes($nimPeminjam);
        $sAmbil = addslashes($waktuAmbilSql);
        $sStat  = addslashes($statusBaru);

        $db->sql("
          UPDATE kunci
          SET nim = '{$sNim}',
              waktu_ambil = '{$sAmbil}',
              waktu_kembali = {$kembaliPart},
              status = '{$sStat}'
          WHERE id_riwayat = {$idRiwayatUbah}
        ");

        $dataEditKunci = null;
        $pesan = 'Riwayat kunci berhasil diperbarui.';
        $tipePesan = 'success';

        $cekAktif = $db->sql("
          SELECT k.id_riwayat, k.nim, k.waktu_ambil, a.nama_anggota, d.nama_dept
          FROM kunci k
          LEFT JOIN anggota a ON k.nim = a.nim
          LEFT JOIN departemen d ON a.id_dept = d.id_dept
          WHERE k.status = 'diambil'
          ORDER BY k.id_riwayat DESC
          LIMIT 1
        ");
        $kunciSedangDiambil = !empty($cekAktif);
        $infoPemegangAktif  = $kunciSedangDiambil ? $cekAktif[0] : null;
      }
    }
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_riwayat'])) {
  $idRiwayatHapus = (int) ($_POST['id_riwayat'] ?? 0);

  if ($roleAdmin !== 'admin' || $idDeptAdmin <= 0) {
    $pesan = 'Akses ditolak.';
    $tipePesan = 'danger';
  } else {
    $cekMilik = $db->sql("
      SELECT k.id_riwayat
      FROM kunci k
      INNER JOIN anggota a ON k.nim = a.nim
      WHERE k.id_riwayat = {$idRiwayatHapus} AND a.id_dept = {$idDeptAdmin}
      LIMIT 1
    ");

    if (empty($cekMilik)) {
      $pesan = 'Anda hanya bisa menghapus riwayat kunci milik anggota departemen sendiri.';
      $tipePesan = 'danger';
    } else {
      $db->sql("
        DELETE FROM kunci
        WHERE id_riwayat = {$idRiwayatHapus}
      ");

      $pesan = 'Riwayat kunci berhasil dihapus.';
      $tipePesan = 'success';

      $cekAktif = $db->sql("
        SELECT k.id_riwayat, k.nim, k.waktu_ambil, a.nama_anggota, d.nama_dept
        FROM kunci k
        LEFT JOIN anggota a ON k.nim = a.nim
        LEFT JOIN departemen d ON a.id_dept = d.id_dept
        WHERE k.status = 'diambil'
        ORDER BY k.id_riwayat DESC
        LIMIT 1
      ");
      $kunciSedangDiambil = !empty($cekAktif);
      $infoPemegangAktif  = $kunciSedangDiambil ? $cekAktif[0] : null;
    }
  }
}
// === END LOGIKA KUNCI ADMIN ===
?>

<!-- === MULAI HALAMAN KUNCI ADMIN === -->
<main class="content">
  <div class="container-fluid p-0">

    <h1 class="h3 mb-1"><strong>Riwayat Kunci</strong> Sekretariat</h1>
    <p class="text-muted mb-4">Kelola peminjaman dan pengembalian kunci sekretariat HMPS</p>

    <?php if ($pesan !== ''): ?>
      <div class="alert alert-<?= $tipePesan ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($pesan) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Tabel Riwayat Kunci</h5>
            <?php if (!$kunciSedangDiambil): ?>
              <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKunci">
                + Ambil Kunci
              </button>
            <?php else: ?>
              <button type="button" class="btn btn-secondary btn-sm" disabled>
                Kunci Sedang Diambil
              </button>
            <?php endif; ?>
          </div>

          <div class="card-body">

            <?php if ($kunciSedangDiambil && $infoPemegangAktif !== null): ?>
              <div class="alert alert-warning d-flex align-items-center mb-3" role="alert">
                <div>
                  Kunci sedang dipegang oleh <strong><?= htmlspecialchars($infoPemegangAktif['nama_anggota'] ?? '-') ?></strong>
                  (<?= htmlspecialchars($infoPemegangAktif['nama_dept'] ?? '-') ?>) sejak
                  <strong><?= htmlspecialchars($infoPemegangAktif['waktu_ambil'] ?? '-') ?></strong>.
                  Ubah status menjadi <strong>dikembalikan</strong> terlebih dahulu sebelum menambah pemegang kunci baru.
                </div>
              </div>
            <?php endif; ?>

            <?php if ($dataEditKunci !== null): ?>
              <?php
              $valAmbilEdit = !empty($dataEditKunci['waktu_ambil'])
                ? date('Y-m-d\TH:i', strtotime($dataEditKunci['waktu_ambil']))
                : date('Y-m-d\TH:i');
              $valKembaliEdit = !empty($dataEditKunci['waktu_kembali'])
                ? date('Y-m-d\TH:i', strtotime($dataEditKunci['waktu_kembali']))
                : '';
              ?>
              <div class="border rounded p-3 mb-4 bg-light">
                <h6 class="mb-3"><strong>Ubah Riwayat Kunci</strong> (Anggota Departemen Anda)</h6>
                <form method="post" action="">
                  <input type="hidden" name="id_riwayat" value="<?= (int) $dataEditKunci['id_riwayat'] ?>">
                  <div class="row g-2">
                    <div class="col-md-3">
                      <label class="form-label">Peminjam (Dept Anda)</label>
                      <select name="nim" class="form-select" required>
                        <?php foreach ($daftarAnggotaDept as $agt): ?>
                          <?php $sel = ($agt['nim'] === $dataEditKunci['nim']) ? 'selected' : ''; ?>
                          <option value="<?= htmlspecialchars($agt['nim']) ?>" <?= $sel ?>>
                            <?= htmlspecialchars($agt['nama_anggota']) ?> (<?= htmlspecialchars($agt['nim']) ?>)
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label">Waktu Ambil</label>
                      <input type="datetime-local" name="waktu_ambil" class="form-control" value="<?= htmlspecialchars($valAmbilEdit) ?>" required>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label">Waktu Kembali</label>
                      <input type="datetime-local" name="waktu_kembali" class="form-control" value="<?= htmlspecialchars($valKembaliEdit) ?>">
                    </div>
                    <div class="col-md-3">
                      <label class="form-label">Status</label>
                      <select name="status" class="form-select" required>
                        <option value="diambil" <?= (($dataEditKunci['status'] ?? '') === 'diambil') ? 'selected' : '' ?>>diambil</option>
                        <option value="dikembalikan" <?= (($dataEditKunci['status'] ?? '') === 'dikembalikan') ? 'selected' : '' ?>>dikembalikan</option>
                      </select>
                    </div>
                  </div>
                  <div class="mt-3 d-flex gap-2">
                    <button type="submit" name="simpan_ubah" class="btn btn-warning btn-sm">Simpan Perubahan</button>
                    <a href="./?page=kunci" class="btn btn-secondary btn-sm">Batal</a>
                  </div>
                </form>
              </div>
            <?php endif; ?>

            <form method="post" action="" class="mb-3">
              <div class="row g-2 align-items-center" style="max-width: 420px;">
                <div class="col">
                  <input
                    type="text"
                    name="tcari"
                    class="form-control"
                    placeholder="Cari nama peminjam..."
                    value="<?= htmlspecialchars($tcari) ?>"
                  >
                </div>
                <div class="col-auto">
                  <button type="submit" name="ccari" class="btn btn-primary">
                    Cari
                  </button>
                </div>
              </div>
            </form>

            <div class="table-responsive">
              <table class="table table-striped table-bordered table-hover my-0">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Departemen</th>
                    <th>Waktu Ambil</th>
                    <th>Waktu Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sqlKunci = "
                    SELECT k.id_riwayat, k.nim, k.waktu_ambil, k.waktu_kembali, k.status,
                           a.nama_anggota, a.id_dept, d.nama_dept
                    FROM kunci k
                    LEFT JOIN anggota a ON k.nim = a.nim
                    LEFT JOIN departemen d ON a.id_dept = d.id_dept
                  ";

                  if (!empty($tcari)) {
                    $safeCari = addslashes($tcari);
                    $sqlKunci .= " WHERE a.nama_anggota LIKE '%{$safeCari}%'";
                  }

                  $sqlKunci .= " ORDER BY k.id_riwayat DESC";

                  $data = $db->sql($sqlKunci);

                  $a = 0;
                  if (!empty($data)) {
                    foreach ($data as $d) {
                      $a++;
                      $idRiwayat    = (int) ($d['id_riwayat'] ?? 0);
                      $idDeptItem   = (int) ($d['id_dept'] ?? 0);
                      $namaPeminjam = htmlspecialchars($d['nama_anggota'] ?? '-');
                      $namaDept     = htmlspecialchars($d['nama_dept'] ?? '-');
                      $waktuAmbil   = htmlspecialchars($d['waktu_ambil'] ?? '-');
                      $waktuKembali = !empty($d['waktu_kembali']) ? htmlspecialchars($d['waktu_kembali']) : '-';
                      $statusRaw    = $d['status'] ?? '-';
                      $statusTeks   = htmlspecialchars($statusRaw);

                      if ($statusRaw === 'diambil') {
                        $badgeStatus = "<span class='badge bg-warning text-dark'>{$statusTeks}</span>";
                      } elseif ($statusRaw === 'dikembalikan') {
                        $badgeStatus = "<span class='badge bg-success'>{$statusTeks}</span>";
                      } else {
                        $badgeStatus = "<span class='badge bg-secondary'>{$statusTeks}</span>";
                      }

                      $milikDeptSendiri = ($roleAdmin === 'admin' && $idDeptAdmin > 0 && $idDeptItem === $idDeptAdmin);

                      if ($milikDeptSendiri) {
                        $aksiHtml = "
                          <div class='d-flex gap-1'>
                            <a href='./?page=kunci&ubah={$idRiwayat}' class='btn btn-warning btn-sm'>Ubah</a>
                            <form method='post' action='' onsubmit=\"return confirm('Hapus riwayat kunci ini?');\" class='d-inline'>
                              <input type='hidden' name='id_riwayat' value='{$idRiwayat}'>
                              <button type='submit' name='hapus_riwayat' class='btn btn-danger btn-sm'>Hapus</button>
                            </form>
                          </div>
                        ";
                      } else {
                        $aksiHtml = "<span class='text-muted small'>Dept lain</span>";
                      }

                      echo "<tr>
                        <td>{$a}</td>
                        <td>{$namaPeminjam}</td>
                        <td>{$namaDept}</td>
                        <td>{$waktuAmbil}</td>
                        <td>{$waktuKembali}</td>
                        <td>{$badgeStatus}</td>
                        <td>{$aksiHtml}</td>
                      </tr>";
                    }
                  }

                  if ($a == 0) {
                    echo "<tr><td colspan='7' class='text-center text-muted'>
                      Tidak ditemukan data berdasarkan kata kunci <span class='text-danger'>" . htmlspecialchars($tcari) . "</span>
                    </td></tr>";
                  } else {
                    if (!empty($tcari)) {
                      echo "<tr><td colspan='7' class='text-center'>
                        Ditemukan <strong class='text-success'>{$a}</strong> data berdasarkan kata kunci <strong class='text-success'>" . htmlspecialchars($tcari) . "</strong>
                      </td></tr>";
                    } else {
                      echo "<tr><td colspan='7' class='text-center'>
                        Ditemukan <strong class='text-success'>{$a}</strong> data.
                      </td></tr>";
                    }
                  }
                  ?>
                </tbody>
              </table>
            </div>

          </div>
        </div>
      </div>
    </div>

    <?php if (!$kunciSedangDiambil): ?>
      <div class="modal fade" id="modalTambahKunci" tabindex="-1" aria-labelledby="modalTambahKunciLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post" action="">
              <div class="modal-header">
                <h5 class="modal-title" id="modalTambahKunciLabel">Catat Pengambilan Kunci</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label class="form-label">Peminjam (Anggota Departemen Anda)</label>
                  <select name="nim" class="form-select" required>
                    <option value="">-- Pilih Anggota --</option>
                    <?php foreach ($daftarAnggotaDept as $agt): ?>
                      <option value="<?= htmlspecialchars($agt['nim']) ?>">
                        <?= htmlspecialchars($agt['nama_anggota']) ?> (<?= htmlspecialchars($agt['nim']) ?>)
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="mb-0">
                  <label class="form-label">Waktu Ambil</label>
                  <input type="datetime-local" name="waktu_ambil" class="form-control" value="<?= date('Y-m-d\TH:i') ?>" required>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="simpan_tambah" class="btn btn-primary">Simpan</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    <?php endif; ?>

  </div>
</main>
<!-- === END HALAMAN KUNCI ADMIN === -->