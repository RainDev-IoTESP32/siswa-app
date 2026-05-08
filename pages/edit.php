<?php
include 'config/database.php';

$errors = [];
$id     = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header('Location: ../index.php');
    exit;
}

$cek  = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id = $id");
$siswa = mysqli_fetch_assoc($cek);

if (!$siswa) {
    header('Location: ../index.php');
    exit;
}

$input = $siswa;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $input['nama']   = trim($_POST['nama']   ?? '');
    $input['nis']    = trim($_POST['nis']    ?? '');
    $input['kelas']  = trim($_POST['kelas']  ?? '');
    $input['alamat'] = trim($_POST['alamat'] ?? '');

    if ($input['nama']  === '') $errors[] = 'Nama wajib diisi.';
    if ($input['nis']   === '') $errors[] = 'NIS wajib diisi.';
    if ($input['kelas'] === '') $errors[] = 'Kelas wajib diisi.';

    if (empty($errors)) {
        $nis  = mysqli_real_escape_string($koneksi, $input['nis']);
        $cek  = mysqli_query($koneksi, "SELECT id FROM siswa WHERE nis = '$nis' AND id != $id");

        if (mysqli_num_rows($cek) > 0) {
            $errors[] = 'NIS sudah digunakan siswa lain.';
        } else {
            $nama   = mysqli_real_escape_string($koneksi, $input['nama']);
            $kelas  = mysqli_real_escape_string($koneksi, $input['kelas']);
            $alamat = mysqli_real_escape_string($koneksi, $input['alamat']);

            $query = "UPDATE siswa
                      SET nama='$nama', nis='$nis', kelas='$kelas', alamat='$alamat'
                      WHERE id=$id";

            if (mysqli_query($koneksi, $query)) {
                header('Location: ../index.php?pesan=edit');
                exit;
            } else {
                $errors[] = 'Gagal memperbarui: ' . mysqli_error($koneksi);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Siswa</title>
    <link rel="stylesheet" href="../assets/style.css" />
</head>
<body>
<div class="container">

    <div class="page-header">
        <h1 class="page-title">Edit Siswa</h1>
        <a href="../index.php" class="btn btn-secondary">← Kembali</a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $err): ?>
                <div><?= htmlspecialchars($err) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="form-wrap">
        <form method="POST">

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama"
                       value="<?= htmlspecialchars($input['nama']) ?>" />
            </div>

            <div class="form-group">
                <label for="nis">NIS</label>
                <input type="text" id="nis" name="nis"
                       value="<?= htmlspecialchars($input['nis']) ?>" />
            </div>

            <div class="form-group">
                <label for="kelas">Kelas</label>
                <select id="kelas" name="kelas">
                    <option value="">-- Pilih Kelas --</option>
                    <?php
                    $kelasList = ['X RPL 1','X RPL 2','XI RPL 1','XI RPL 2','XII RPL 1','XII RPL 2'];
                    foreach ($kelasList as $k):
                    ?>
                        <option value="<?= $k ?>"
                            <?= $input['kelas'] === $k ? 'selected' : '' ?>>
                            <?= $k ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat"
                ><?= htmlspecialchars($input['alamat']) ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="../index.php" class="btn btn-secondary">Batal</a>
            </div>

        </form>
    </div>

</div>
</body>
</html>