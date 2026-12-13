<?php
$tcari = $_POST['tcari'] ?? '';
?>

<main class="content reveal-cards">
  <div class="container-fluid p-0">

    <h1 class="h3 mb-1"><strong>Jadwal Piket</strong> Sekretariat</h1>
    <p class="text-muted mb-4">Daftar jadwal piket anggota sekretariat HMPS</p>

    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">Tabel Jadwal Piket</h5>
          </div>

          <div class="card-body">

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
                    <th>Nama Anggota</th>
                    <th>Departemen</th>
                    <th>Tanggal Piket</th>
                    <th>Keterangan</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sqlPiket = "
                    SELECT jp.tanggal_piket, jp.keterangan, a.nama_anggota, d.nama_dept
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
                      $namaAnggota = htmlspecialchars($d['nama_anggota'] ?? '-');
                      $namaDept    = htmlspecialchars($d['nama_dept'] ?? '-');
                      $tanggal     = htmlspecialchars($d['tanggal_piket'] ?? '-');
                      $keterangan  = htmlspecialchars($d['keterangan'] ?? '-');

                      echo "<tr>
                        <td>{$a}</td>
                        <td>{$namaAnggota}</td>
                        <td>{$namaDept}</td>
                        <td>{$tanggal}</td>
                        <td>{$keterangan}</td>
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