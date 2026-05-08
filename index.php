<?php
include 'config/database.php';

$query     = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY created_at DESC");
$siswaList = mysqli_fetch_all($query, MYSQLI_ASSOC);

$pesan = $_GET['pesan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manajemen Siswa</title>
    <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
<div class="container">

    <div class="page-header">
        <h1 class="page-title">Data Siswa</h1>
        <a href="pages/tambah.php" class="btn btn-primary">+ Tambah Siswa</a>
    </div>

    <?php if ($pesan === 'tambah'): ?>
        <div class="alert alert-success">Siswa berhasil ditambahkan.</div>
    <?php elseif ($pesan === 'edit'): ?>
        <div class="alert alert-success">Data siswa berhasil diperbarui.</div>
    <?php elseif ($pesan === 'hapus'): ?>
        <div class="alert alert-success">Siswa berhasil dihapus.</div>
    <?php endif; ?>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($siswaList)): ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">Belum ada data siswa.</div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($siswaList as $no => $siswa): ?>
                        <tr>
                            <td><?= $no + 1 ?></td>
                            <td><?= htmlspecialchars($siswa['nis']) ?></td>
                            <td><?= htmlspecialchars($siswa['nama']) ?></td>
                            <td><?= htmlspecialchars($siswa['kelas']) ?></td>
                            <td><?= htmlspecialchars($siswa['alamat']) ?></td>
                            <td class="actions">
                                <a href="pages/edit.php?id=<?= $siswa['id'] ?>"
                                   class="btn btn-warning">Edit</a>
                                <a href="pages/hapus.php?id=<?= $siswa['id'] ?>"
                                   class="btn btn-danger"
                                   onclick="return confirm('Hapus siswa ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>