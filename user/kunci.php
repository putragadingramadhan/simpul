<?php
$tcari = $_POST['tcari'] ?? '';
?>

<main class="content reveal-cards">
  <div class="container-fluid p-0">

    <h1 class="h3 mb-1"><strong>Riwayat Kunci</strong> Sekretariat</h1>
    <p class="text-muted mb-4">Daftar peminjaman dan pengembalian kunci sekretariat HMPS</p>

    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">Tabel Riwayat Kunci</h5>
          </div>

          <div class="card-body">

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
                  <button type="submit" name="ccari" class="btn btn-primary d-inline-flex align-items-center" title="Cari">
                    <i class="align-middle" data-lucide="search"></i>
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
                    <th>Waktu Ambil</th>
                    <th>Waktu Kembali</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sqlKunci = "
                    SELECT k.waktu_ambil, k.waktu_kembali, k.status, a.nama_anggota
                    FROM kunci k
                    LEFT JOIN anggota a ON k.nim = a.nim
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
                      $namaPeminjam = htmlspecialchars($d['nama_anggota'] ?? '-');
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

                      echo "<tr>
                        <td>{$a}</td>
                        <td>{$namaPeminjam}</td>
                        <td>{$waktuAmbil}</td>
                        <td>{$waktuKembali}</td>
                        <td>{$badgeStatus}</td>
                      </tr>";
                    }
                  }

                  if ($a == 0) {
                    echo "<tr><td colspan='5' class='text-center text-muted'>
                      Tidak ditemukan data berdasarkan kata kunci <span class='text-danger'>" . htmlspecialchars($tcari) . "</span>
                    </td></tr>";
                  } else {
                    if (!empty($tcari)) {
                      echo "<tr><td colspan='5' class='text-center'>
                        Ditemukan <strong class='text-success'>{$a}</strong> data berdasarkan kata kunci <strong class='text-success'>" . htmlspecialchars($tcari) . "</strong>
                      </td></tr>";
                    } else {
                      echo "<tr><td colspan='5' class='text-center'>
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

  </div>
</main>