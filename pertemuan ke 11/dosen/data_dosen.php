<?php
declare(strict_types = 1);

require_once __DIR__ . "/../../pertemuan ke 12/auth_check.php";
require_once __DIR__ . "/../../pertemuan ke 12/config/koneksi.php";

$pesan = '';
$tipepesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Hapus'])) {
    $id = $_POST['id_hapus'] ?? '';

    try {
        $sql = "DELETE FROM tbl_dosen WHERE Id_dosen = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $pesan = 'Data dosen berhasil dihapus';
        $tipepesan = 'success';
    } catch (PDOException $e) {
        $pesan = 'Data dosen gagal dihapus';
        $tipepesan = 'danger';
    }
}

try {
    $sql = "SELECT Id_dosen, NIDN, Nama_Dosen, Jurusan FROM tbl_dosen ORDER BY Id_dosen ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $daftardosen = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Adanya Error di sintkas pemanggilan = ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Data Dosen</title>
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
                        <a class="nav-link" href="/SIAKAD/pertemuan ke 11/dashboard.php">Dashboard</a>
                        <a class="nav-link active" href="/SIAKAD/pertemuan ke 11/mahasiswa/data_mahasiswa.php">Data Mahasiswa</a>
                    </div>
                    <a class="navbar-brand border rounded-5 bg-primary text-white px-3" aria-current="page" href="data_dosen.php">Data Dosen</a>
                    <div class="navbar-nav">
                        <a class="nav-link active" href="/SIAKAD/pertemuan ke 11/matakuliah/data_matakuliah.php">Data Mata Kuliah</a>
                        <a class="nav-link" href="/SIAKAD/pertemuan ke 13/manajement/databarang.php">Data Barang</a>
                    </div>
                </div>
                <h3>Dosen PEI</h3>
            </div>
        </nav>

        <div class="container-fluid mt-5">
            <?php if ($pesan !== '') { ?>
                <div class="container alert alert-<?= $tipepesan ?>"><?= htmlspecialchars($pesan) ?></div>
            <?php } ?>

            <div class="container p-0">
                <div class="container bg-primary p-3 border rounded-top-3">
                    <div class="container justify-content-between align-items-center d-flex">
                        <h1 style="color: white;">Dosen</h1>
                    </div>
                </div>
                <div class="overflow-auto border rounded-bottom-3">
                    <table class="table table-striped mb-0 align-middle">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 10%;">Id Dosen</th>
                                <th scope="col" style="width: 5%;">NIDN</th>
                                <th scope="col" style="width: 30%;">Nama Dosen</th>
                                <th scope="col" style="width: 30%;">Jurusan</th>
                                <th scope="col" style="width: 15%;">Tambahan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daftardosen as $listdosen) { ?>
                            <tr>
                                <th scope="row"><?= $listdosen['Id_dosen'] ?></th>
                                <td><?= htmlspecialchars($listdosen['NIDN']) ?></td>
                                <td><?= htmlspecialchars($listdosen['Nama_Dosen']) ?></td>
                                <td><?= htmlspecialchars($listdosen['Jurusan']) ?></td>
                                <td>
                                    <a href="edit_dosen.php?id=<?= $listdosen['Id_dosen'] ?>" class="btn btn-warning">Edit</a>
                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#hapus<?= $listdosen['Id_dosen'] ?>">Hapus</button>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php foreach ($daftardosen as $d) { ?>
        <div class="modal fade" id="hapus<?= $d['Id_dosen'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="post">
                        <div class="modal-header">
                            <h5 class="modal-title">Hapus Data</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Apakah yakin ingin menghapus data dosen bernama <b><?= htmlspecialchars($d['Nama_Dosen']) ?></b>?</p>
                            <input type="hidden" name="id_hapus" value="<?= $d['Id_dosen'] ?>">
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