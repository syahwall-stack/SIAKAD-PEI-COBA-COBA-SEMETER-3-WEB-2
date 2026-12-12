<?php

declare(strict_types=1);

require_once __DIR__ . "/../../pertemuan ke 12/auth_check.php";
require_once __DIR__ . "/../../pertemuan ke 12/config/koneksi.php";

$keyword = trim((string) ($_GET['Keyword'] ?? ''));
$limit = 5;
$pesan = '';
$tipepesan = '';
$halamanAktif = (int) ($_GET['halaman'] ?? 1);
if ($halamanAktif < 1) {
    $halamanAktif = 1;
}

function linkpaginasi(int $nomorHalaman, string $keyword): string
{
    $parameter = [
        'Keyword' => $keyword,
        'halaman' => $nomorHalaman
    ];
    return 'data_mahasiswa.php?' . http_build_query($parameter);
}

// Hapus data dijalankan lebih dulu, supaya data yang baru dihapus
// langsung hilang dari daftar di bawah.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Hapus'])) {
    $id = $_POST['id_hapus'] ?? '';

    try {
        $sql = "DELETE FROM tbl_mahasiswa WHERE Id_Mahasiswa = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $pesan = 'Data mahasiswa berhasil dihapus';
        $tipepesan = 'success';
    } catch (PDOException $e) {
        $pesan = 'Data mahasiswa gagal dihapus';
        $tipepesan = 'danger';
    }
}

$kondisi = [];
$params = [];

if ($keyword !== '') {
    $kondisi[] = "Nama_Mahasiswa LIKE :keyword";
    $params[':keyword'] = '%' . $keyword . '%';
}

$whereClause = '';

if ($kondisi !== []) {
    $whereClause = 'WHERE ' . implode(' AND ', $kondisi);
}

$daftarmahasiswa = [];
$totalhalaman = 1;

try {
    $sqltotal = "SELECT COUNT(*) FROM tbl_mahasiswa $whereClause";
    $stmttotal = $pdo->prepare($sqltotal);
    $stmttotal->execute($params);
    $totalData = (int) $stmttotal->fetchColumn();

    $totalhalaman = max(1, (int) ceil($totalData / $limit));
    if ($halamanAktif > $totalhalaman) {
        $halamanAktif = $totalhalaman;
    }
    $offset = ($halamanAktif - 1) * $limit;

    $sql = "SELECT * FROM tbl_mahasiswa $whereClause
            ORDER BY Id_Mahasiswa ASC
            LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    foreach ($params as $nama => $nilai) {
        $stmt->bindValue($nama, $nilai);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $daftarmahasiswa = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Adanya error pada sintaks pemanggilan = ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary ">
        <div class="container-fluid border-bottom mx-3 py-2">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link active" href="/SIAKAD/pertemuan ke 11/dashboard.php">Dashboard</a>
                </div>
                <a class="navbar-brand border rounded-5 bg-primary text-white px-3" aria-current="page" href="data_mahasiswa.php">Data Mahasiswa</a>
                <div class="navbar-nav">
                    <a class="nav-link active" href="/SIAKAD/pertemuan ke 11/dosen/data_dosen.php">Data Dosen</a>
                    <a class="nav-link" href="/SIAKAD/pertemuan ke 11/matakuliah/data_matakuliah.php">Data Mata Kuliah</a>
                    <a class="nav-link" href="/SIAKAD/pertemuan ke 13/manajement/databarang.php">Data Barang</a>
                </div>
            </div>

            <h3>Dashboard PEI</h3>
        </div>
    </nav>

    <div class="container-fluid mt-5">
        <?php if ($pesan !== '') { ?>
            <div class="container alert alert-<?= $tipepesan ?>"><?= htmlspecialchars($pesan) ?></div>
        <?php } ?>
        <div class="container p-0">
            <div class="container bg-primary p-3 border rounded-top-3">
                <div class="container d-flex flex-wrap gap-2 justify-content-between align-items-center">
                    <h1 style="color: white;">Data Mahasiswa</h1>
                    <form action="data_mahasiswa.php" method="GET">
                        <div class="input-group w-auto">
                            <input type="text" class="form-control" placeholder="Cari Mahasiswa" id="Keyword" name="Keyword" value="<?= htmlspecialchars($keyword) ?>" aria-label="Cari Mahasiswa">
                            <button class="btn btn-light" type="submit">Cari</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="overflow-auto border rounded-bottom-3">
                <table class="table table-striped mb-0 align-middle">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 10%;">Id Mahasiswa</th>
                            <th scope="col" style="width: 5%;">NIM</th>
                            <th scope="col" style="width: 30%;">Nama Mahasiswa</th>
                            <th scope="col" style="width: 30%;">Jurusan</th>
                            <th scope="col" style="width: 15%;">Tambahan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftarmahasiswa as $listmahasiswa) { ?>
                            <tr>
                                <th scope="row"><?= $listmahasiswa['Id_Mahasiswa'] ?></th>
                                <td><?= htmlspecialchars($listmahasiswa['NIM']) ?></td>
                                <td><?= htmlspecialchars($listmahasiswa['Nama_Mahasiswa']) ?></td>
                                <td><?= htmlspecialchars($listmahasiswa['Jurusan']) ?></td>
                                <td>
                                    <a href="edit_mahasiswa.php?id=<?= $listmahasiswa['Id_Mahasiswa'] ?>" class="btn btn-warning">Edit</a>
                                    <button type="button" data-bs-toggle="modal" data-bs-target="#hapus<?= $listmahasiswa['Id_Mahasiswa'] ?>" class="btn btn-danger">Hapus</button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <nav class="mt-3">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?= $halamanAktif <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= htmlspecialchars(linkpaginasi($halamanAktif - 1, $keyword)) ?>">&laquo;</a>
                    </li>

                    <?php for ($i = 1; $i <= $totalhalaman; $i++) { ?>
                        <li class="page-item <?= $i === $halamanAktif ? 'active' : '' ?>">
                            <a class="page-link" href="<?= htmlspecialchars(linkpaginasi($i, $keyword)) ?>"><?= $i ?></a>
                        </li>
                    <?php } ?>

                    <li class="page-item <?= $halamanAktif >= $totalhalaman ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= htmlspecialchars(linkpaginasi($halamanAktif + 1, $keyword)) ?>">&raquo;</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>

    <?php foreach ($daftarmahasiswa as $m) { ?>
        <div class="modal fade" id="hapus<?= $m['Id_Mahasiswa'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="post">
                        <div class="modal-header">
                            <h5 class="modal-title">Hapus Data</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Apakah yakin ingin menghapus data mahasiswa bernama <b><?= htmlspecialchars($m['Nama_Mahasiswa']) ?></b>?</p>
                            <input type="hidden" name="id_hapus" value="<?= $m['Id_Mahasiswa'] ?>">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" name="Hapus" class="btn btn-danger">Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php } ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>