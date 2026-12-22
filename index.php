<?php
require_once 'config.php';

$status = $_GET['status'] ?? '';
$prodi = trim($_GET['prodi'] ?? '');
$q = trim($_GET['q'] ?? '');

$allowed_status = ['Aktif', 'Cuti', 'Lulus'];
if (!in_array($status, $allowed_status, true)) {
    $status = '';
}

// Ringkasan jumlah mahasiswa
$summary_sql = "
    SELECT
        COUNT(*) AS total,
        COALESCE(SUM(CASE WHEN status = 'Aktif' THEN 1 ELSE 0 END), 0) AS total_aktif,
        COALESCE(SUM(CASE WHEN status IN ('Cuti', 'Lulus') THEN 1 ELSE 0 END), 0) AS total_lainnya
    FROM mahasiswa
";
$summary = $conn->query($summary_sql)->fetch_assoc();

// Daftar program studi unik untuk dropdown filter
$prodi_result = $conn->query('SELECT DISTINCT prodi FROM mahasiswa ORDER BY prodi ASC');
$prodi_list = [];
while ($p = $prodi_result->fetch_assoc()) {
    $prodi_list[] = $p['prodi'];
}

// Query daftar mahasiswa dengan filter dinamis (prepared statement)
$conditions = [];
$params = [];
$types = '';

if ($status !== '') {
    $conditions[] = 'status = ?';
    $params[] = $status;
    $types .= 's';
}

if ($prodi !== '') {
    $conditions[] = 'prodi = ?';
    $params[] = $prodi;
    $types .= 's';
}

if ($q !== '') {
    $conditions[] = '(nim LIKE ? OR nama LIKE ? OR email LIKE ?)';
    $keyword = '%' . $q . '%';
    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;
    $types .= 'sss';
}

$sql = 'SELECT id, nim, nama, prodi, angkatan, email, status FROM mahasiswa';
if (!empty($conditions)) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= ' ORDER BY angkatan DESC, nim ASC';

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$pesan = $_GET['pesan'] ?? '';
$pesan_map = [
    'tambah' => 'Data mahasiswa baru berhasil ditambahkan.',
    'edit' => 'Data mahasiswa berhasil diperbarui.',
    'hapus' => 'Data mahasiswa berhasil dihapus.',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pendataan Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <a class="brand" href="index.php">Pendataan<span>Mahasiswa</span></a>
            <a class="btn btn-primary" href="tambah.php">+ Tambah Mahasiswa</a>
        </div>
    </nav>

    <main class="container">
        <header class="page-header">
            <div>
                <h1>Dashboard Data Mahasiswa</h1>
                <p>Kelola informasi akademik, program studi, angkatan, dan status mahasiswa.</p>
            </div>
        </header>

        <?php if (isset($pesan_map[$pesan])): ?>
            <div class="alert alert-success"><?= e($pesan_map[$pesan]) ?></div>
        <?php endif; ?>

        <section class="summary-grid" aria-label="Ringkasan Mahasiswa">
            <div class="card summary-card">
                <div class="label">Total Mahasiswa</div>
                <div class="value total"><?= (int) $summary['total'] ?></div>
            </div>
            <div class="card summary-card">
                <div class="label">Mahasiswa Aktif</div>
                <div class="value aktif"><?= (int) $summary['total_aktif'] ?></div>
            </div>
            <div class="card summary-card">
                <div class="label">Cuti / Lulus</div>
                <div class="value lainnya"><?= (int) $summary['total_lainnya'] ?></div>
            </div>
        </section>

        <section class="card">
            <form class="filter-bar" method="get" action="index.php">
                <input
                    type="text"
                    name="q"
                    placeholder="Cari NIM, nama, atau email..."
                    value="<?= e($q) ?>"
                >
                <select name="prodi" aria-label="Filter program studi">
                    <option value="">Semua Program Studi</option>
                    <?php foreach ($prodi_list as $item_prodi): ?>
                        <option value="<?= e($item_prodi) ?>" <?= $prodi === $item_prodi ? 'selected' : '' ?>>
                            <?= e($item_prodi) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <select name="status" aria-label="Filter status mahasiswa">
                    <option value="">Semua Status</option>
                    <?php foreach ($allowed_status as $st): ?>
                        <option value="<?= e($st) ?>" <?= $status === $st ? 'selected' : '' ?>>
                            <?= e($st) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-primary" type="submit">Filter</button>
                <?php if ($status !== '' || $prodi !== '' || $q !== ''): ?>
                    <a class="btn btn-secondary" href="index.php">Reset</a>
                <?php endif; ?>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Program Studi</th>
                            <th>Angkatan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows === 0): ?>
                            <tr>
                                <td colspan="6" class="empty-state">
                                    Belum ada data mahasiswa yang sesuai. Silakan tambahkan data baru.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><strong><?= e($row['nim']) ?></strong></td>
                                    <td>
                                        <strong><?= e($row['nama']) ?></strong>
                                        <span class="subtext"><?= e($row['email']) ?></span>
                                    </td>
                                    <td><?= e($row['prodi']) ?></td>
                                    <td><?= (int) $row['angkatan'] ?></td>
                                    <td>
                                        <span class="badge badge-<?= e(strtolower($row['status'])) ?>">
                                            <?= e($row['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a class="btn btn-edit" href="edit.php?id=<?= (int) $row['id'] ?>">Edit</a>
                                            <form
                                                method="post"
                                                action="hapus.php"
                                                onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?');"
                                            >
                                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                                <button class="btn btn-delete" type="submit">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer>
        Sistem Pendataan Mahasiswa &bull; Project Tugas Pemrograman Web II (3TPWA)
    </footer>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
