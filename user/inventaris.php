<?php
$tcari = $_POST['tcari'] ?? '';

?>


<main class="content reveal-cards">
  <div class="container-fluid p-0">

    
    <h1 class="h3 mb-1"><strong>Data Inventaris</strong> Sekretariat HMPS</h1>
    <p class="text-muted mb-4">Daftar seluruh barang inventaris HMPS</p>
    
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">Daftar Barang Inventaris</h5>
          </div>

          <div class="card-body">

            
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
                    <th>Milik Dept</th>
                    <th>Nama Barang</th>
                    <th class="text-end">Jumlah</th>
                    <th>Satuan</th>
                    <th>Kondisi</th>
                    <th>Keterangan</th>
                  </tr>
                </thead>
                <tbody>
                  
                  <?php
                  if (empty($tcari)) {
                    $data = $db->sql("
                      SELECT i.nama_barang, i.jumlah, i.satuan, i.kondisi, i.keterangan, d.nama_dept
                      FROM inventaris i
                      LEFT JOIN departemen d ON i.id_dept = d.id_dept
                      ORDER BY i.id_barang ASC
                    ");
                  } else {
                    $safeCari = addslashes($tcari);
                    $data = $db->sql("
                      SELECT i.nama_barang, i.jumlah, i.satuan, i.kondisi, i.keterangan, d.nama_dept
                      FROM inventaris i
                      LEFT JOIN departemen d ON i.id_dept = d.id_dept
                      WHERE i.nama_barang LIKE '%{$safeCari}%'
                      ORDER BY i.id_barang ASC
                    ");
                  }

                  $a = 0;
                  if (!empty($data)) {
                    foreach ($data as $d) {
                      $a++;
                      $dept       = htmlspecialchars($d['nama_dept'] ?? '-');
                      $namaBarang = htmlspecialchars($d['nama_barang'] ?? '-');
                      $jumlah     = htmlspecialchars($d['jumlah'] ?? 0);
                      $satuan     = htmlspecialchars($d['satuan'] ?? '-');
                      $kondisi    = htmlspecialchars($d['kondisi'] ?? '-');
                      $keterangan = htmlspecialchars($d['keterangan'] ?? '-');

                      echo "<tr>
                        <td>{$a}</td>
                        <td>{$dept}</td>
                        <td>{$namaBarang}</td>
                        <td class='text-end'>{$jumlah}</td>
                        <td>{$satuan}</td>
                        <td>{$kondisi}</td>
                        <td>{$keterangan}</td>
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
                        Ditemukan <strong class='text-success'>{$a}</strong> inventaris berdasarkan kata kunci <strong class='text-success'>" . htmlspecialchars($tcari) . "</strong>
                      </td></tr>";
                    } else {
                      echo "<tr><td colspan='7' class='text-center'>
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
    <!-- === END CARD INVENTARIS === -->

  </div>
</main>
<!-- === END HALAMAN INVENTARIS === -->