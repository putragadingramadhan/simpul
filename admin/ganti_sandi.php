<?php
$email = $_SESSION['email'] ?? '';
$pesan = '';
$tipePesan = '';

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_sandi'])){
    $sandiLama = $_POST['sandi_lama'] ?? '';
    $sandiBaru = $_POST['sandi_baru'] ?? '';
    $konfirmasiSandi = $_POST['konfirmasi_sandi'] ?? '';

    if($sandiLama === '' || $sandiBaru === '' || $konfirmasiSandi === ''){
        $pesan = 'Semua kolom wajib diisi.';
        $tipePesan = 'danger';
    }elseif($sandiBaru !== $konfirmasiSandi){
        $pesan = 'sandi baru dan konfirmasi sandi tidak sama.';
        $tipePesan = 'danger';
    }elseif(strlen($sandiBaru) < 6){
        $pesan = 'sandi baru minimal 6 karakter';
        $tipePesan = 'warning';
    }else{
        $safeEmail = addslashes($email);
        $dataUser = $db->sql("
        SELECT id_user, pass
        FROM user
        WHERE alamat_email = '{$safeEmail}'
        LIMIT 1
        ");

        if(empty($dataUser)){
            $pesan = 'Akun tidak ditemukan.';
            $tipePesan = 'danger';
        }else{
            $passDb = $dataUser[0]['pass'] ?? '';
            $sandiValid = password_verify($sandiLama, $passDb) || (md5($sandiLama) === $passDb);

            if(!$sandiValid){
                $pesan = 'Sandi lama tidak sesuai.';
                $tipePesan = 'danger';
            }else{
                $hashBaru = password_hash($sandiBaru, PASSWORD_DEFAULT);
                $safeHash = addslashes($hashBaru);
                $idUser = (int) $dataUser[0]['id_user'];

                $db->sql("
                UPDATE user
                SET pass = '{$safeHash}'
                WHERE id_user = {$idUser}
                ");

                $pesan = 'Sandi berhasil diperbaharui.';
                $tipePesan = 'success';
            }
        }
    }
}
?>

<main class="content">
  <div class="container-fluid p-0">

    <h1 class="h3 mb-1"><strong>Gandi Password</strong> Akun Anda</h1>
    <p class="text-muted mb-4">Perbaharui kata sandi akun SIMPUL anda secara berkala</p>

    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">Formulir Ubah sandi</h5>
          </div>
          <div class="card-body">
            <?php if($pesan !== ''):?>
              <div class="alert alert-<?=$tipePesan?> alert-dismissible fade show" role="alert">
                <?=htmlspecialchars($pesan)?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
              </div>
            <?php endif;?>

            <form method="POST" action="">
              <div class="mb-3">
                <label for="sandi_lama" class="form-label">Sandi Lama</label>
                <input type="password" id="sandi_lama" name="sandi_lama" class="form-control" autocomplete="current-password" required>
              </div>

              <div class="mb-3">
                <label for="sandi_baru" class="form-label">Sandi Baru</label>
                <input type="password" id="sandi_baru" name="sandi_baru" class="form-control" autocomplete="new-password" required>
              </div>

              <div class="mb-3">
                <label for="konfirmasi_sandi" class="form-label">Konfirmasi Sandi Baru</label>
                <input type="password" id="konfirmasi_sandi" name="konfirmasi_sandi" class="form-control" autocomplete="new-password" required>
              </div>

              <button type="submit" name="simpan_sandi" class="btn btn-primary">
                Simpan Sandi
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>

  </div>
</main>