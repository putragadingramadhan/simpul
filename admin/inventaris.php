<?php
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

$editId         = isset($_GET['ubah']) ? (int) $_GET['ubah'] : 0;
$dataEditBarang = null;

if ($editId > 0 && $roleAdmin === 'admin' && $idDeptAdmin > 0) {
  $cekEdit = $db->sql("
    SELECT id_barang, id_dept, nama_barang, jumlah, satuan, kondisi, keterangan
    FROM inventaris
    WHERE id_barang = {$editId} AND id_dept = {$idDeptAdmin}
    LIMIT 1
  ");
  if (!empty($cekEdit)) {
    $dataEditBarang = $cekEdit[0];
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_tambah'])) {
  if ($roleAdmin !== 'admin' || $idDeptAdmin <= 0) {
    $pesan = 'Akses ditolak atau departemen akun tidak valid.';
    $tipePesan = 'danger';
  } else {
    $namaBarang = trim($_POST['nama_barang'] ?? '');
    $jumlah     = (int) ($_POST['jumlah'] ?? 0);
    $satuan     = trim($_POST['satuan'] ?? '');
    $kondisi    = trim($_POST['kondisi'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if ($namaBarang === '' || $satuan === '' || $kondisi === '') {
      $pesan = 'Nama barang, satuan, dan kondisi wajib diisi.';
      $tipePesan = 'warning';
    } else {
      $sNama = addslashes($namaBarang);
      $sSat  = addslashes($satuan);
      $sKond = addslashes($kondisi);
      $sKet  = addslashes($keterangan);

      $db->sql("
        INSERT INTO inventaris (id_dept, nama_barang, jumlah, satuan, kondisi, keterangan)
        VALUES ({$idDeptAdmin}, '{$sNama}', {$jumlah}, '{$sSat}', '{$sKond}', '{$sKet}')
      ");

      $pesan = 'Barang inventaris berhasil ditambahkan.';
      $tipePesan = 'success';
    }
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_ubah'])) {
  $idBarangUbah = (int) ($_POST['id_barang'] ?? 0);

  if ($roleAdmin !== 'admin' || $idDeptAdmin <= 0) {
    $pesan = 'Akses ditolak.';
    $tipePesan = 'danger';
  } else {
    $cekMilik = $db->sql("
      SELECT id_barang
      FROM inventaris
      WHERE id_barang = {$idBarangUbah} AND id_dept = {$idDeptAdmin}
      LIMIT 1
    ");

    if (empty($cekMilik)) {
      $pesan = 'Anda hanya bisa mengubah inventaris milik departemen sendiri.';
      $tipePesan = 'danger';
    } else {
      $namaBarang = trim($_POST['nama_barang'] ?? '');
      $jumlah     = (int) ($_POST['jumlah'] ?? 0);
      $satuan     = trim($_POST['satuan'] ?? '');
      $kondisi    = trim($_POST['kondisi'] ?? '');
      $keterangan = trim($_POST['keterangan'] ?? '');

      $sNama = addslashes($namaBarang);
      $sSat  = addslashes($satuan);
      $sKond = addslashes($kondisi);
      $sKet  = addslashes($keterangan);

      $db->sql("
        UPDATE inventaris
        SET nama_barang = '{$sNama}',
            jumlah = {$jumlah},
            satuan = '{$sSat}',
            kondisi = '{$sKond}',
            keterangan = '{$sKet}'
        WHERE id_barang = {$idBarangUbah} AND id_dept = {$idDeptAdmin}
      ");

      $dataEditBarang = null;
      $pesan = 'Data inventaris berhasil diubah.';
      $tipePesan = 'success';
    }
    echo"<script>alert('Perubahan berhasil disimpan');</script>";
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_barang'])) {
  $idBarangHapus = (int) ($_POST['id_barang'] ?? 0);

  if ($roleAdmin !== 'admin' || $idDeptAdmin <= 0) {
    $pesan = 'Akses ditolak.';
    $tipePesan = 'danger';
  } else {
    $cekMilik = $db->sql("
      SELECT id_barang
      FROM inventaris
      WHERE id_barang = {$idBarangHapus} AND id_dept = {$idDeptAdmin}
      LIMIT 1
    ");

    if (empty($cekMilik)) {
      $pesan = 'Anda hanya bisa menghapus inventaris milik departemen sendiri.';
      $tipePesan = 'danger';
    } else {
      $db->sql("
        DELETE FROM inventaris
        WHERE id_barang = {$idBarangHapus} AND id_dept = {$idDeptAdmin}
      ");

      $pesan = 'Data inventaris berhasil dihapus.';
      $tipePesan = 'success';
    }
  }
}
?>

<main class="content">
  <div class="container-fluid p-0">

    <h1 class="h3 mb-1"><strong>Data Inventaris</strong> Sekretariat HMPS</h1>
    <p class="text-muted mb-4">Kelola barang inventaris departemen Anda di sekretariat HMPS</p>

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
            <h5 class="card-title mb-0">Daftar Barang Inventaris</h5>
            <!-- tambah inventaris -->
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">
              + Tambah Barang
            </button>
          </div>

          <div class="card-body">

            <?php if ($dataEditBarang !== null): ?>
              <div class="border rounded p-3 mb-4 bg-light">
                <h6 class="mb-3"><strong>Ubah Barang</strong> (Milik Departemen Anda)</h6>
                <form method="post" action="">
                  <input type="hidden" name="id_barang" value="<?= (int) $dataEditBarang['id_barang'] ?>">
                  <div class="row g-2">
                    <div class="col-md-4">
                      <label class="form-label">Nama Barang</label>
                      <input type="text" name="nama_barang" class="form-control" value="<?= htmlspecialchars($dataEditBarang['nama_barang'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-2">
                      <label class="form-label">Jumlah</label>
                      <input type="number" name="jumlah" class="form-control" min="0" value="<?= (int) ($dataEditBarang['jumlah'] ?? 0) ?>" required>
                    </div>
                    <div class="col-md-2">
                      <label class="form-label">Satuan</label>
                      <input type="text" name="satuan" class="form-control" value="<?= htmlspecialchars($dataEditBarang['satuan'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-2">
                      <label class="form-label">Kondisi</label>
                      <input type="text" name="kondisi" class="form-control" value="<?= htmlspecialchars($dataEditBarang['kondisi'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-2">
                      <label class="form-label">Keterangan</label>
                      <input type="text" name="keterangan" class="form-control" value="<?= htmlspecialchars($dataEditBarang['keterangan'] ?? '') ?>">
                    </div>
                  </div>
                  <div class="mt-3 d-flex gap-2">
                    <button type="submit" name="simpan_ubah" class="btn btn-warning btn-sm">Simpan Perubahan</button>
                    <?php 
                    echo"<script>alert('Perubahan berhasil disimpan');</script>";
                    
                    ?>
                    <a href="./?page=inventaris" class="btn btn-secondary btn-sm">Batal</a>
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
                    placeholder="Cari nama barang..."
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
                    <th>Milik Dept</th>
                    <th>Nama Barang</th>
                    <th class="text-end">Jumlah</th>
                    <th>Satuan</th>
                    <th>Kondisi</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sqlInventaris = "
                    SELECT i.id_barang, i.id_dept, i.nama_barang, i.jumlah, i.satuan, i.kondisi, i.keterangan, d.nama_dept
                    FROM inventaris i
                    LEFT JOIN departemen d ON i.id_dept = d.id_dept
                  ";

                  if (!empty($tcari)) {
                    $safeCari = addslashes($tcari);
                    $sqlInventaris .= " WHERE i.nama_barang LIKE '%{$safeCari}%'";
                  }

                  $sqlInventaris .= " ORDER BY i.id_barang ASC";

                  $data = $db->sql($sqlInventaris);

                  $a = 0;
                  if (!empty($data)) {
                    foreach ($data as $d) {
                      $a++;
                      $idBarang   = (int) ($d['id_barang'] ?? 0);
                      $idDeptItem = (int) ($d['id_dept'] ?? 0);
                      $dept       = htmlspecialchars($d['nama_dept'] ?? '-');
                      $namaBarang = htmlspecialchars($d['nama_barang'] ?? '-');
                      $jumlah     = htmlspecialchars($d['jumlah'] ?? 0);
                      $satuan     = htmlspecialchars($d['satuan'] ?? '-');
                      $kondisi    = htmlspecialchars($d['kondisi'] ?? '-');
                      $keterangan = htmlspecialchars($d['keterangan'] ?? '-');

                      $milikSendiri = ($roleAdmin === 'admin' && $idDeptAdmin > 0 && $idDeptItem === $idDeptAdmin);

                      if ($milikSendiri) {
                        $aksiHtml = "
                          <div class='d-flex gap-1'>
                            <a href='./?page=inventaris&ubah={$idBarang}' class='btn btn-warning btn-sm'>Ubah</a>
                            <form method='post' action='' onsubmit=\"return confirm('Hapus barang ini?');\" class='d-inline'>
                              <input type='hidden' name='id_barang' value='{$idBarang}'>
                              <button type='submit' name='hapus_barang' class='btn btn-danger btn-sm'>Hapus</button>
                            </form>
                          </div>
                        ";
                      } else {
                        $aksiHtml = "<span class='text-muted small'>Dept lain</span>";
                      }

                      echo "<tr>
                        <td>{$a}</td>
                        <td>{$dept}</td>
                        <td>{$namaBarang}</td>
                        <td class='text-end'>{$jumlah}</td>
                        <td>{$satuan}</td>
                        <td>{$kondisi}</td>
                        <td>{$keterangan}</td>
                        <td>{$aksiHtml}</td>
                      </tr>";
                    }
                  }

                  if ($a == 0) {
                    echo "<tr><td colspan='8' class='text-center text-muted'>
                      Tidak ditemukan data berdasarkan kata kunci <span class='text-danger'>" . htmlspecialchars($tcari) . "</span>
                    </td></tr>";
                  } else {
                    if (!empty($tcari)) {
                      echo "<tr><td colspan='8' class='text-center'>
                        Ditemukan <strong class='text-success'>{$a}</strong> inventaris berdasarkan kata kunci <strong class='text-success'>" . htmlspecialchars($tcari) . "</strong>
                      </td></tr>";
                    } else {
                      echo "<tr><td colspan='8' class='text-center'>
                        Ditemukan <strong class='text-success'>{$a}</strong> inventaris.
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

    <div class="modal fade" id="modalTambahBarang" tabindex="-1" aria-labelledby="modalTambahBarangLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <form method="post" action="">
            <div class="modal-header">
              <h5 class="modal-title" id="modalTambahBarangLabel">Tambah Barang Inventaris</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" required>
              </div>
              <div class="row g-2 mb-3">
                <div class="col-6">
                  <label class="form-label">Jumlah</label>
                  <input type="number" name="jumlah" class="form-control" min="0" value="1" required>
                </div>
                <div class="col-6">
                  <label class="form-label">Satuan</label>
                  <input type="text" name="satuan" class="form-control" placeholder="pcs / unit / buah" required>
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label">Kondisi</label>
                <input type="text" name="kondisi" class="form-control" placeholder="Baik / Rusak Ringan" required>
              </div>
              <div class="mb-0">
                <label class="form-label">Keterangan</label>
                <input type="text" name="keterangan" class="form-control">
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

  </div>
</main>