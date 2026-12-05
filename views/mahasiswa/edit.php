<?php
$mahasiswa = $data["mahasiswa"] ?? [];
$programStudi = $data["programStudi"] ?? [];
$errors = $data["errors"] ?? [];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="container-sm">
    <div class="card">
        <div class="page-header">
            <div>
                <h1 class="page-title">Edit Mahasiswa</h1>
                <p class="page-subtitle">Perbarui informasi data diri atau program studi mahasiswa</p>
            </div>
            <a href="index.php?action=mahasiswa" class="btn btn-secondary btn-sm">
                &larr; Kembali
            </a>
        </div>

        <?php if (count($errors) > 0): ?>
            <div class="alert alert-danger">
                <span class="alert-title">Terjadi Kesalahan:</span>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?action=mahasiswa-update&id=<?= (int) ($mahasiswa["id"] ?? 0) ?>">
            <div class="info-box">
                <div>
                    <span class="info-box-label">NIM Saat Ini</span>
                    <div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 2px;">
                        Otomatis berubah jika Prodi / Angkatan diganti
                    </div>
                </div>
                <span class="badge-nim"><?= htmlspecialchars($mahasiswa["nim"] ?? "") ?></span>
            </div>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input
                    id="nama"
                    type="text"
                    name="nama"
                    value="<?= htmlspecialchars($mahasiswa["nama"] ?? "") ?>"
                >
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="<?= htmlspecialchars($mahasiswa["email"] ?? "") ?>"
                >
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="id_prodi">Program Studi</label>
                    <select id="id_prodi" name="id_prodi">
                        <option value="">-- Pilih Program Studi --</option>
                        <?php foreach ($programStudi as $prodi): ?>
                            <option
                                value="<?= $prodi["id_prodi"] ?>"
                                <?= (($mahasiswa["id_prodi"] ?? "") == $prodi["id_prodi"]) ? "selected" : "" ?>
                            >
                                <?= htmlspecialchars($prodi["kd_prodi"] . " - " . $prodi["nama_prodi"]) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="angkatan">Tahun Angkatan</label>
                    <input
                        id="angkatan"
                        type="number"
                        name="angkatan"
                        min="2000"
                        max="2100"
                        value="<?= htmlspecialchars($mahasiswa["angkatan"] ?? "") ?>"
                    >
                </div>
            </div>

            <div class="form-actions">
                <a href="index.php?action=mahasiswa" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>