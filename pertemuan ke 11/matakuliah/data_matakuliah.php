<?php
declare(strict_types = 1);

require_once __DIR__ . "/../../pertemuan ke 12/auth_check.php";
require_once __DIR__ . "/../../pertemuan ke 12/config/koneksi.php";

$pesan = '';
$tipepesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Hapus'])) {
    $id = $_POST['id_hapus'] ?? '';

    try {
        $sql = "DELETE FROM tbl_matakuliah WHERE Id_Matakuliah = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $pesan = 'Data mata kuliah berhasil dihapus';
        $tipepesan = 'success';
    } catch (PDOException $e) {
        $pesan = 'Data mata kuliah gagal dihapus';
        $tipepesan = 'danger';
    }
}

try {
    $sql = "SELECT Id_Matakuliah, Kode_Matakuliah, Nama_Matakuliah, Jurusan FROM tbl_matakuliah ORDER BY Id_Matakuliah ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $daftarmatakuliah = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Adanya Error di sintkas pemanggilan = ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Data Mata Kuliah</title>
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
                        <a class="nav-link" href="/SIAKAD/pertemuan ke 11/mahasiswa/data_mahasiswa.php">Data Mahasiswa</a>
                        <a class="nav-link active" href="/SIAKAD/pertemuan ke 11/dosen/data_dosen.php">Data Dosen</a>
                        <a class="navbar-brand border rounded-5 bg-primary text-white px-3" aria-current="page" href="data_matakuliah.php">Data Mata Kuliah</a>
                        <a class="nav-link active" href="/SIAKAD/pertemuan ke 13/manajement/databarang.php">Data Barang</a>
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
                        <h1 style="color: white;">Data Mata Kuliah</h1>
                    </div>
                </div>
                <div class="overflow-auto border rounded-bottom-3">
                    <table class="table table-striped mb-0 align-middle">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 12%;">Id Matakuliah</th>
                                <th scope="col" style="width: 15%;">Kode Matakuliah</th>
                                <th scope="col" style="width: 25%;">Nama Matakuliah</th>
                                <th scope="col" style="width: 30%;">Jurusan</th>
                                <th scope="col" style="width: 15%;">Tambahan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daftarmatakuliah as $listmatkul) { ?>
                            <tr>
                                <th scope="row"><?= $listmatkul['Id_Matakuliah'] ?></th>
                                <td><?= htmlspecialchars($listmatkul['Kode_Matakuliah']) ?></td>
                                <td><?= htmlspecialchars($listmatkul['Nama_Matakuliah']) ?></td>
                                <td><?= htmlspecialchars($listmatkul['Jurusan']) ?></td>
                                <td>
                                    <a href="/pertemuan ke 11/matakuliah/edit_matakuliah.php?id=<?= $listmatkul['Id_Matakuliah'] ?>" class="btn btn-warning">Edit</a>
                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#hapus<?= $listmatkul['Id_Matakuliah'] ?>">Hapus</button>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php foreach ($daftarmatakuliah as $mk) { ?>
        <div class="modal fade" id="hapus<?= $mk['Id_Matakuliah'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="post">
                        <div class="modal-header">
                            <h5 class="modal-title">Hapus Data</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Apakah yakin ingin menghapus mata kuliah <b><?= htmlspecialchars($mk['Nama_Matakuliah']) ?></b>?</p>
                            <input type="hidden" name="id_hapus" value="<?= $mk['Id_Matakuliah'] ?>">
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