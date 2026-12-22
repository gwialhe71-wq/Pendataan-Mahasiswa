<?php
require_once 'config.php';

$errors = [];
$nim = '';
$nama = '';
$prodi = '';
$angkatan = date('Y');
$email = '';
$status = 'Aktif';
$allowed_status = ['Aktif', 'Cuti', 'Lulus'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = trim($_POST['nim'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $prodi = trim($_POST['prodi'] ?? '');
    $angkatan = trim($_POST['angkatan'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $status = $_POST['status'] ?? '';

    if ($nim === '') {
        $errors[] = 'NIM wajib diisi.';
    }
    if ($nama === '') {
        $errors[] = 'Nama mahasiswa wajib diisi.';
    }
    if ($prodi === '') {
        $errors[] = 'Program studi wajib diisi.';
    }
    if (!ctype_digit($angkatan) || (int) $angkatan < 2000 || (int) $angkatan > (int) date('Y') + 1) {
        $errors[] = 'Tahun angkatan tidak valid.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }
    if (!in_array($status, $allowed_status, true)) {
        $errors[] = 'Status mahasiswa tidak valid.';
    }

    // Cek duplikasi NIM
    if (empty($errors)) {
        $cek = $conn->prepare('SELECT id FROM mahasiswa WHERE nim = ?');
        $cek->bind_param('s', $nim);
        $cek->execute();
        $cek->store_result();
        if ($cek->num_rows > 0) {
            $errors[] = 'NIM sudah terdaftar. Gunakan NIM yang berbeda.';
        }
        $cek->close();
    }

    if (empty($errors)) {
        $stmt = $conn->prepare(
            'INSERT INTO mahasiswa (nim, nama, prodi, angkatan, email, status) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $angkatan_val = (int) $angkatan;
        $stmt->bind_param('sssiss', $nim, $nama, $prodi, $angkatan_val, $email, $status);
        $stmt->execute();
        $stmt->close();
        $conn->close();

        header('Location: index.php?pesan=tambah');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa — Pendataan Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <a class="brand" href="index.php">Pendataan<span>Mahasiswa</span></a>
            <a class="btn btn-secondary" href="index.php">&larr; Kembali</a>
        </div>
    </nav>

    <main class="container">
        <div class="card form-card">
            <header class="page-header">
                <div>
                    <h1>Tambah Data Mahasiswa</h1>
                    <p>Masukkan biodata dan status akademik mahasiswa baru.</p>
                </div>
            </header>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="tambah.php">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nim">NIM</label>
                        <input type="text" id="nim" name="nim" maxlength="20" required value="<?= e($nim) ?>" placeholder="Contoh: 202401025">
                    </div>
                    <div class="form-group">
                        <label for="angkatan">Angkatan</label>
                        <input type="number" id="angkatan" name="angkatan" min="2000" max="<?= (int) date('Y') + 1 ?>" required value="<?= e($angkatan) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" maxlength="120" required value="<?= e($nama) ?>" placeholder="Contoh: Andi Wijaya">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="prodi">Program Studi</label>
                        <input type="text" id="prodi" name="prodi" maxlength="80" required value="<?= e($prodi) ?>" placeholder="Contoh: Teknik Informatika">
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <?php foreach ($allowed_status as $st): ?>
                                <option value="<?= e($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" maxlength="120" required value="<?= e($email) ?>" placeholder="Contoh: andi.wijaya@example.ac.id">
                </div>

                <div class="form-actions">
                    <button class="btn btn-primary" type="submit">Simpan Data</button>
                    <a class="btn btn-secondary" href="index.php">Batal</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
