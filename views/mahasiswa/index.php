<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php
$message = $data["message"] ?? null;
$mahasiswa = $data["mahasiswa"] ?? [];
?>

<div class="container">
    <div class="card">
        <div class="page-header">
            <div>
                <h1 class="page-title">Data Mahasiswa</h1>
                <p class="page-subtitle">Kelola informasi akademik dan data registrasi mahasiswa</p>
            </div>
            <a href="index.php?action=mahasiswa-create" class="btn btn-primary">
                + Tambah Mahasiswa
            </a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <?php if (count($mahasiswa) > 0): ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 55px;">No</th>
                            <th>NIM</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Program Studi</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($mahasiswa as $row): ?>
                            <tr>
                                <td class="text-muted"><?= $no ?></td>
                                <td>
                                    <span class="badge-nim"><?= htmlspecialchars($row["nim"]) ?></span>
                                </td>
                                <td class="fw-semibold"><?= htmlspecialchars($row["nama"]) ?></td>
                                <td class="text-muted"><?= htmlspecialchars($row["email"]) ?></td>
                                <td>
                                    <span class="badge-prodi"><?= htmlspecialchars($row["nama_prodi"]) ?></span>
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a href="index.php?action=mahasiswa-edit&id=<?= $row["id"] ?>" class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>
                                        <a href="index.php?action=mahasiswa-delete&id=<?= $row["id"] ?>" class="btn btn-sm btn-outline-danger">
                                            Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php $no++; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>Belum ada data mahasiswa</h3>
                <p>Silakan tambahkan data mahasiswa baru untuk mulai mengelola daftar.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>