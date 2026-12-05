<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php
$mahasiswa = $data["mahasiswa"] ?? null;

if (!$mahasiswa) {
    die("Data mahasiswa tidak tersedia.");
}
?>

<div class="container-sm">
    <div class="card">
        <div class="page-header">
            <div>
                <h1 class="page-title">Konfirmasi Hapus</h1>
                <p class="page-subtitle">Tindakan ini bersifat permanen dan tidak dapat dibatalkan</p>
            </div>
        </div>

        <div class="alert alert-danger" style="margin-bottom: 16px;">
            Apakah Anda yakin ingin menghapus data mahasiswa berikut dari sistem?
        </div>

        <div class="detail-list">
            <div class="detail-item">
                <span class="detail-label">NIM</span>
                <span class="detail-value">
                    <span class="badge-nim"><?= htmlspecialchars($mahasiswa["nim"]) ?></span>
                </span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Nama Lengkap</span>
                <span class="detail-value"><?= htmlspecialchars($mahasiswa["nama"]) ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Email</span>
                <span class="detail-value"><?= htmlspecialchars($mahasiswa["email"]) ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Program Studi</span>
                <span class="detail-value">
                    <span class="badge-prodi"><?= htmlspecialchars($mahasiswa["nama_prodi"]) ?></span>
                </span>
            </div>
        </div>

        <form method="POST" action="index.php?action=mahasiswa-destroy&id=<?= $mahasiswa["id"] ?>">
            <div class="form-actions">
                <a href="index.php?action=mahasiswa" class="btn btn-secondary">
                    Batal
                </a>
                <button type="submit" class="btn btn-danger">
                    Ya, Hapus Data
                </button>
            </div>
        </form>
    </div>
</div>

</body>
</html>