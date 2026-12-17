<?php
// === MULAI LOGIKA JADWAL PIKET ADMIN & SUPERADMIN ===
$email = $_SESSION['email'] ?? '';
$tcari = $_POST['tcari'] ?? '';
$pesan = '';
$tipePesan = '';

$safeEmail = addslashes($email);
$akunData  = $db->sql("
  SELECT id_user, id_dept, role
  FROM user
  WHERE alamat_email = '{$safeEmail}'
  LIMIT 1
");

$idDeptAkun = !empty($akunData) ? (int) ($akunData[0]['id_dept'] ?? 0) : 0;
$roleAkun   = $akunData[0]['role'] ?? '';

$isSuperAdmin = ($roleAkun === 'superadmin');
$isAdmin      = ($roleAkun === 'admin');

$daftarDept = $db->sql("
  SELECT id_dept, nama_dept
  FROM departemen
  ORDER BY nama_dept ASC
");

$daftarAnggota = $db->sql("
  SELECT nim, nama_anggota, id_dept
  FROM anggota
  ORDER BY nama_anggota ASC
");

$editJadwalId   = isset($_GET['ubah_jadwal']) ? (int) $_GET['ubah_jadwal'] : 0;
$dataEditJadwal = null;
if ($editJadwalId > 0 && $isSuperAdmin) {
  $cekEdit = $db->sql("
    SELECT id_jadwal, id_dept, nim, tanggal_piket, keterangan, komentar_admin
    FROM jadwal_piket
    WHERE id_jadwal = {$editJadwalId}
    LIMIT 1
  ");
  if (!empty($cekEdit)) {
    $dataEditJadwal = $cekEdit[0];
  }
}

$komentarJadwalId   = isset($_GET['komentar']) ? (int) $_GET['komentar'] : 0;
$dataKomentarJadwal = null;
if ($komentarJadwalId > 0 && $isAdmin && $idDeptAkun > 0) {
  $cekKomen = $db->sql("
    SELECT jp.id_jadwal, jp.id_dept, jp.tanggal_piket, jp.keterangan, jp.komentar_admin,
           a.nama_anggota, d.nama_dept
    FROM jadwal_piket jp
    LEFT JOIN anggota a ON jp.nim = a.nim
    LEFT JOIN departemen d ON jp.id_dept = d.id_dept
    WHERE jp.id_jadwal = {$komentarJadwalId} AND jp.id_dept = {$idDeptAkun}
    LIMIT 1
  ");
  if (!empty($cekKomen)) {
    $dataKomentarJadwal = $cekKomen[0];
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_tambah_jadwal'])) {
  if (!$isSuperAdmin) {
    $pesan = 'Hanya superadmin yang dapat menambah jadwal piket.';
    $tipePesan = 'danger';
  } else {
    $idDeptBaru  = (int) ($_POST['id_dept'] ?? 0);
    $nimBaru     = trim($_POST['nim'] ?? '');
    $tanggalBaru = trim($_POST['tanggal_piket'] ?? '');
    $ketBaru     = trim($_POST['keterangan'] ?? '');

    if ($idDeptBaru <= 0 || $nimBaru === '' || $tanggalBaru === '') {
      $pesan = 'Departemen, anggota, dan tanggal piket wajib diisi.';
      $tipePesan = 'warning';
    } else {
      $sNim = addslashes($nimBaru);
      $sTgl = addslashes($tanggalBaru);

      $cekBentrok = $db->sql("
        SELECT id_jadwal
        FROM jadwal_piket
        WHERE nim = '{$sNim}' AND tanggal_piket = '{$sTgl}'
        LIMIT 1
      ");

      if (!empty($cekBentrok)) {
        $pesan = 'Jadwal bentrok: anggota tersebut sudah memiliki jadwal piket pada tanggal tersebut.';
        $tipePesan = 'danger';
      } else {
        $sKet = addslashes($ketBaru);
        $db->sql("
          INSERT INTO jadwal_piket (id_dept, nim, tanggal_piket, keterangan, komentar_admin)
          VALUES ({$idDeptBaru}, '{$sNim}', '{$sTgl}', '{$sKet}', NULL)
        ");

        $pesan = 'Jadwal piket berhasil ditambahkan.';
        $tipePesan = 'success';
      }
    }
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_ubah_jadwal'])) {
  if (!$isSuperAdmin) {
    $pesan = 'Hanya superadmin yang dapat mengubah jadwal piket.';
    $tipePesan = 'danger';
  } else {
    $idJadwalUbah = (int) ($_POST['id_jadwal'] ?? 0);
    $idDeptUbah   = (int) ($_POST['id_dept'] ?? 0);
    $nimUbah      = trim($_POST['nim'] ?? '');
    $tanggalUbah  = trim($_POST['tanggal_piket'] ?? '');
    $ketUbah      = trim($_POST['keterangan'] ?? '');

    if ($idJadwalUbah <= 0 || $idDeptUbah <= 0 || $nimUbah === '' || $tanggalUbah === '') {
      $pesan = 'Data perubahan jadwal belum lengkap.';
      $tipePesan = 'warning';
    } else {
      $sNim = addslashes($nimUbah);
      $sTgl = addslashes($tanggalUbah);

      $cekBentrok = $db->sql("
        SELECT id_jadwal
        FROM jadwal_piket
        WHERE nim = '{$sNim}' AND tanggal_piket = '{$sTgl}' AND id_jadwal != {$idJadwalUbah}
        LIMIT 1
      ");

      if (!empty($cekBentrok)) {
        $pesan = 'Jadwal bentrok: anggota tersebut sudah terdaftar di jadwal lain pada tanggal tersebut.';
        $tipePesan = 'danger';
      } else {
        $sKet = addslashes($ketUbah);
        $db->sql("
          UPDATE jadwal_piket
          SET id_dept = {$idDeptUbah},
              nim = '{$sNim}',
              tanggal_piket = '{$sTgl}',
              keterangan = '{$sKet}'
          WHERE id_jadwal = {$idJadwalUbah}
        ");

        $dataEditJadwal = null;
        $pesan = 'Jadwal piket berhasil diubah.';
        $tipePesan = 'success';
      }
    }
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_jadwal'])) {
  if (!$isSuperAdmin) {
    $pesan = 'Hanya superadmin yang dapat menghapus jadwal piket.';
    $tipePesan = 'danger';
  } else {
    $idJadwalHapus = (int) ($_POST['id_jadwal'] ?? 0);
    if ($idJadwalHapus > 0) {
      $db->sql("
        DELETE FROM jadwal_piket
        WHERE id_jadwal = {$idJadwalHapus}
      ");
      $pesan = 'Jadwal piket berhasil dihapus.';
      $tipePesan = 'success';
    }
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_komentar_admin'])) {
  if (!$isAdmin || $idDeptAkun <= 0) {
    $pesan = 'Hanya admin departemen yang dapat memberi komentar pada jadwal departemennya.';
    $tipePesan = 'danger';
  } else {
    $idJadwalKomen = (int) ($_POST['id_jadwal'] ?? 0);
    $komentarBaru  = trim($_POST['komentar_admin'] ?? '');

    $cekMilikDept = $db->sql("
      SELECT id_jadwal
      FROM jadwal_piket
      WHERE id_jadwal = {$idJadwalKomen} AND id_dept = {$idDeptAkun}
      LIMIT 1
    ");

    if (empty($cekMilikDept)) {
      $pesan = 'Anda hanya dapat berkomentar pada jadwal milik departemen Anda sendiri.';
      $tipePesan = 'danger';
    } else {
      if ($komentarBaru === '') {
        $komenSql = "NULL";
      } else {
        $komenSql = "'" . addslashes($komentarBaru) . "'";
      }

      $db->sql("
        UPDATE jadwal_piket
        SET komentar_admin = {$komenSql}
        WHERE id_jadwal = {$idJadwalKomen} AND id_dept = {$idDeptAkun}
      ");

      $dataKomentarJadwal = null;
      $pesan = 'Komentar admin berhasil disimpan.';
      $tipePesan = 'success';
    }
  }
}
// === END LOGIKA JADWAL PIKET ADMIN & SUPERADMIN ===
?>

<!-- === MULAI HALAMAN JADWAL PIKET === -->
<main class="content">
  <div class="container-fluid p-0">

    <h1 class="h3 mb-1"><strong>Jadwal Piket</strong> Sekretariat</h1>
    <p class="text-muted mb-4">Daftar jadwal piket anggota sekretariat HMPS</p>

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
            <h5 class="card-title mb-0">Tabel Jadwal Piket</h5>
            <?php if ($isSuperAdmin): ?>
              <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahJadwal">
                + Tambah Jadwal
              </button>
            <?php endif; ?>
          </div>

          <div class="card-body">

            <?php if ($isSuperAdmin && $dataEditJadwal !== null): ?>
              <div class="border rounded p-3 mb-4 bg-light">
                <h6 class="mb-3"><strong>Ubah Jadwal Piket</strong> (Superadmin)</h6>
                <form method="post" action="">
                  <input type="hidden" name="id_jadwal" value="<?= (int) $dataEditJadwal['id_jadwal'] ?>">
                  <div class="row g-2">
                    <div class="col-md-3">
                      <label class="form-label">Departemen</label>
                      <select name="id_dept" class="form-select" required>
                        <?php foreach ($daftarDept as $dept): ?>
                          <?php $sel = ((int) $dept['id_dept'] === (int) $dataEditJadwal['id_dept']) ? 'selected' : ''; ?>
                          <option value="<?= (int) $dept['id_dept'] ?>" <?= $sel ?>>
                            <?= htmlspecialchars($dept['nama_dept']) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label">Anggota</label>
                      <select name="nim" class="form-select" required>
                        <?php foreach ($daftarAnggota as $agt): ?>
                          <?php $sel = ($agt['nim'] === $dataEditJadwal['nim']) ? 'selected' : ''; ?>
                          <option value="<?= htmlspecialchars($agt['nim']) ?>" <?= $sel ?>>
                            <?= htmlspecialchars($agt['nama_anggota']) ?> (<?= htmlspecialchars($agt['nim']) ?>)
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label">Tanggal Piket</label>
                      <input type="date" name="tanggal_piket" class="form-control" value="<?= htmlspecialchars($dataEditJadwal['tanggal_piket'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label">Keterangan</label>
                      <input type="text" name="keterangan" class="form-control" value="<?= htmlspecialchars($dataEditJadwal['keterangan'] ?? '') ?>">
                    </div>
                  </div>
                  <div class="mt-3 d-flex gap-2">
                    <button type="submit" name="simpan_ubah_jadwal" class="btn btn-warning btn-sm">Simpan Perubahan</button>
                    <a href="./?page=piket" class="btn btn-secondary btn-sm">Batal</a>
                  </div>
                </form>
              </div>
            <?php endif; ?>

            <?php if ($isAdmin && $dataKomentarJadwal !== null): ?>
              <div class="border rounded p-3 mb-4 bg-light">
                <h6 class="mb-2"><strong>Komentar Admin</strong> — <?= htmlspecialchars($dataKomentarJadwal['nama_anggota'] ?? '-') ?> (<?= htmlspecialchars($dataKomentarJadwal['tanggal_piket'] ?? '-') ?>)</h6>
                <form method="post" action="">
                  <input type="hidden" name="id_jadwal" value="<?= (int) $dataKomentarJadwal['id_jadwal'] ?>">
                  <div class="mb-2">
                    <textarea name="komentar_admin" rows="3" class="form-control" placeholder="Tulis komentar atau catatan jadwal untuk departemen Anda..."><?= htmlspecialchars($dataKomentarJadwal['komentar_admin'] ?? '') ?></textarea>
                  </div>
                  <div class="d-flex gap-2">
                    <button type="submit" name="simpan_komentar_admin" class="btn btn-primary btn-sm">Simpan Komentar</button>
                    <a href="./?page=piket" class="btn btn-secondary btn-sm">Batal</a>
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
                    placeholder="Cari nama anggota atau departemen..."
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
                    <th>Nama Anggota</th>
                    <th>Departemen</th>
                    <th>Tanggal Piket</th>
                    <th>Keterangan</th>
                    <th>Komentar Admin</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sqlPiket = "
                    SELECT jp.id_jadwal, jp.id_dept, jp.nim, jp.tanggal_piket, jp.keterangan, jp.komentar_admin,
                           a.nama_anggota, d.nama_dept
                    FROM jadwal_piket jp
                    LEFT JOIN anggota a ON jp.nim = a.nim
                    LEFT JOIN departemen d ON jp.id_dept = d.id_dept
                  ";

                  if (!empty($tcari)) {
                    $safeCari = addslashes($tcari);
                    $sqlPiket .= " WHERE a.nama_anggota LIKE '%{$safeCari}%' OR d.nama_dept LIKE '%{$safeCari}%'";
                  }

                  $sqlPiket .= " ORDER BY jp.tanggal_piket DESC, jp.id_jadwal ASC";

                  $data = $db->sql($sqlPiket);

                  $a = 0;
                  if (!empty($data)) {
                    foreach ($data as $d) {
                      $a++;
                      $idJadwal      = (int) ($d['id_jadwal'] ?? 0);
                      $idDeptItem    = (int) ($d['id_dept'] ?? 0);
                      $namaAnggota   = htmlspecialchars($d['nama_anggota'] ?? '-');
                      $namaDept      = htmlspecialchars($d['nama_dept'] ?? '-');
                      $tanggal       = htmlspecialchars($d['tanggal_piket'] ?? '-');
                      $keterangan    = htmlspecialchars($d['keterangan'] ?? '-');
                      $komentarRaw   = trim((string) ($d['komentar_admin'] ?? ''));
                      $komentarTeks  = $komentarRaw !== '' ? nl2br(htmlspecialchars($komentarRaw)) : "<span class='text-muted'>-</span>";

                      if ($isSuperAdmin) {
                        $aksiHtml = "
                          <div class='d-flex gap-1'>
                            <a href='./?page=piket&ubah_jadwal={$idJadwal}' class='btn btn-warning btn-sm'>Ubah</a>
                            <form method='post' action='' onsubmit=\"return confirm('Hapus jadwal piket ini?');\" class='d-inline'>
                              <input type='hidden' name='id_jadwal' value='{$idJadwal}'>
                              <button type='submit' name='hapus_jadwal' class='btn btn-danger btn-sm'>Hapus</button>
                            </form>
                          </div>
                        ";
                      } elseif ($isAdmin && $idDeptAkun > 0 && $idDeptItem === $idDeptAkun) {
                        $aksiHtml = "<a href='./?page=piket&komentar={$idJadwal}' class='btn btn-outline-primary btn-sm'>Komentar</a>";
                      } else {
                        $aksiHtml = "<span class='text-muted small'>Hanya lihat</span>";
                      }

                      echo "<tr>
                        <td>{$a}</td>
                        <td>{$namaAnggota}</td>
                        <td>{$namaDept}</td>
                        <td>{$tanggal}</td>
                        <td>{$keterangan}</td>
                        <td>{$komentarTeks}</td>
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

    <?php if ($isSuperAdmin): ?>
      <div class="modal fade" id="modalTambahJadwal" tabindex="-1" aria-labelledby="modalTambahJadwalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="post" action="">
              <div class="modal-header">
                <h5 class="modal-title" id="modalTambahJadwalLabel">Tambah Jadwal Piket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label class="form-label">Departemen</label>
                  <select name="id_dept" class="form-select" required>
                    <option value="">-- Pilih Departemen --</option>
                    <?php foreach ($daftarDept as $dept): ?>
                      <option value="<?= (int) $dept['id_dept'] ?>">
                        <?= htmlspecialchars($dept['nama_dept']) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label">Anggota</label>
                  <select name="nim" class="form-select" required>
                    <option value="">-- Pilih Anggota --</option>
                    <?php foreach ($daftarAnggota as $agt): ?>
                      <option value="<?= htmlspecialchars($agt['nim']) ?>">
                        <?= htmlspecialchars($agt['nama_anggota']) ?> (<?= htmlspecialchars($agt['nim']) ?>)
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label">Tanggal Piket</label>
                  <input type="date" name="tanggal_piket" class="form-control" required>
                </div>
                <div class="mb-0">
                  <label class="form-label">Keterangan</label>
                  <input type="text" name="keterangan" class="form-control">
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="simpan_tambah_jadwal" class="btn btn-primary">Simpan</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    <?php endif; ?>

  </div>
</main>
<!-- === END HALAMAN JADWAL PIKET === -->