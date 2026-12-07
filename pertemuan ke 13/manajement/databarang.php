<?php
declare(strict_types = 1);

require_once __DIR__ . "/../../pertemuan ke 12/auth_check.php";
require_once __DIR__ . "/../../pertemuan ke 12/config/koneksi.php";

$keyword = trim((string) ($_GET['Keyword'] ?? ''));
$kategori = trim((string) ($_GET['Kategori'] ?? ''));
$pesan = "";
$limit = 5;
$HalamanAktif = (int) ($_GET['halaman'] ?? 1);
if ($HalamanAktif < 1) {
    $HalamanAktif = 1;
}

function linkpaginasi(int $nomorHalaman, string $keyword, string $kategori): string
{
    $parameter = [
        'Keyword' => $keyword,
        'Kategori' => $kategori,
        'halaman' => $nomorHalaman
    ];
    return 'databarang.php?' . http_build_query($parameter);
}
$kondisi = [];
$params = [];

if($keyword !== ''){
$kondisi[] = "Nama_Barang LIKE :keyword";
$params[':Keyword'] = "%" . $keyword . "%";
}


if($kategori !== ''){
$kondisi[] = "Kategori LIKE :keyword";
$params[':kategori'] = $kategori;
}


$whereClause = "";

if($kondisi !== []){
$whereClause = "WHERE" . implode("AND" , $kondisi);
}

$DaftarBarang = [];
$totalhalaman = 1;
try{
    $sqltotal = "SELECT COUNT(*) FROM tbl_barang
                $whereClause";
    $stmttotal = $pdo -> prepare($sqltotal);
    $stmttotal->execute($params);
    $totalData = (int) $stmttotal->fetchColumn();

    $totalhalaman = max (1, (int) ceil($totalData/$limit));
    if ($HalamanAktif > $totalhalaman){
        $HalamanAktif = $totalhalaman;
    }
    $offset = ($HalamanAktif - 1 ) * $limit;

    $sql = "SELECT * FROM tbl_barang $whereClause ORDER BY Id_Barang ASC LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    foreach ($params as $nama => $nilai){
        $stmt ->bindValue($nama , $nilai);
    }
    $stmt -> bindValue(':limit', $limit ,  PDO::PARAM_INT);
    $stmt -> bindValue(':offset', $offset ,  PDO::PARAM_INT);
    $stmt -> execute();
    $DaftarBarang = $stmt ->fetchAll(PDO::FETCH_ASSOC);
}catch (PDOException $e) {
    die('Adanya error pada sintaks pemanggilan = ' . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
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
                        <a class="nav-link active" href="/pertemuan ke 11/dashboard.php">Dashboard</a>
                    </div>
                        <a class="navbar-brand border rounded-5 bg-primary text-white px-3" aria-current="page" href="/pertemuan ke 11/mahasiswa/data_mahasiswa.php">Data Mahasiswa</a>
                    <div class="navbar-nav">
                        <a class="nav-link active" href="/pertemuan ke 11/dosen/data_dosen.php">Data Dosen</a>
                        <a class="nav-link" href="/pertemuan ke 11/matakuliah/data_matakuliah.php">Data Mata Kuliah</a>
                        <a class="nav-link active" href="/pertemuan ke 13/manajement/databarang.php">Data Dosen</a>
                        <a class="nav-link" href="/pertemuan ke 11/matakuliah/data_matakuliah.php">Data Barang</a>
                    </div>
                </div>
                <h3>Dashboard PEI</h3>
            </div>
        </nav>

        <div class="container">
            <?php if ($pesan !== '') { ?>
                <div class="container alert alert-<?= $tipepesan ?>"><?= htmlspecialchars($pesan) ?></div>
            <?php } ?>
            <div class="container p-0">
                <div class="container bg-primary p-3 border rounded-top-3">
                    <div class="container d-flex flex-wrap gap-2 justify-content-between align-items-center">
                        <h1 style="color: white;">Data Barang</h1>
                        <form action="databarang.php" method="GET">
                            <div class="input-group w-auto ">
                                <select class="form-select mx-3" name="Kategori">
                                    <option value="">Semua Kategori</option>
                                    <option value="Audio" <?= $kategori === 'Audio' ? 'selected' : '' ?>>Audio</option>
                                    <option value="Elektronik" <?=  $kategori === 'Elektronik' ? 'selected' : '' ?>>Elektronik</option>
                                    <option value="Kelistrikan" <?=  $kategori === 'Kelistrikan' ? 'selected' : '' ?>>Kelistirkan</option>
                                    <option value="Komunikasi" <?=  $kategori === 'Komunikasi' ? 'selected' : '' ?>>Komunikasi</option>
                                    <option value="Perlengkapan Acara" <?=  $kategori === 'Perlengkapan Acara' ? 'selected' : '' ?>>Perlengkapan Acara</option>
                                    <option value="Perlengkapan Jamuan" <?=  $kategori === 'Perlengkapan Jamuan' ? 'selected' : ''  ?>>Perlengkapan Jamuan</option>
                                    <option value="Perlengkpana Rapat" <?=  $kategori === 'Perlengkapan Rapat' ? 'selected' : '' ?>>Perlengkapan Rapat</option>
                                </select>
                                <input type="text" class="form-control" placeholder="Cari Barang" id="Keyword" name="Keyword" value="<?= htmlspecialchars($keyword) ?>" aria-label="Cari Barang">
                                <button class="btn btn-light" type="submit">Cari</button>
                        </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="overflow-auto border rounded-bottom-3">
                <table class="table table-striped mb-0 align-middle">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 8%;">Id Barang</th>
                            <th scope="col" style="width: 10%;">Kode Barang</th>
                            <th scope="col" style="width: 30%;">Nama Barang</th>
                            <th scope="col" style="width: 15%;">Kategori</th>
                            <th scope="col" style="width: 5%;">Stok</th>
                            <th scope="col" style="width: 15%;">Harga</th>
                            <th scope="col" style="width: 15%;">Tambahan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($DaftarBarang as $listBarang) { ?>
                        <tr>
                            <th scope="row"><?= $listBarang['Id_Barang'] ?></th>
                            <td><?= htmlspecialchars($listBarang['Kode_Barang']) ?></td>
                            <td><?= htmlspecialchars($listBarang['Nama_Barang']) ?></td>
                            <td><?= htmlspecialchars($listBarang['Kategori']) ?></td>
                            <td><?= ($listBarang['Stock']) ?></td>
                            <td><?= htmlspecialchars($listBarang['Harga']) ?></td>
                            <td>
                                <a href="/pertemuan ke 11/mahasiswa/edit_mahasiswa.php?id=<?= $listBarang['Id_Barang'] ?>" class="btn btn-warning">Edit</a>
                                <button type="button" data-bs-toggle="modal" data-bs-target="#hapus<?= $listBarang['Id_Barang'] ?>" class="btn btn-danger">Hapus</button>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

                <nav class="mt-3 ">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= $HalamanAktif <= 1 ? 'disabled' : '' ?>">
                            <a class="page-item" href="<?= htmlspecialchars(linkpaginasi($HalamanAktif - 1, $keyword, $kategori)) ?>"></a>
                        </li>
                        <?php for ($i=1 ; $i<=$totalhalaman ; $i++) { ?>
                            <li class="page-item <?= $i === $HalamanAktif ? 'active' : '' ?>">
                                <a class="page-link" href="<?= htmlspecialchars(linkpaginasi($i, $keyword,$kategori)) ?>"><?= $i ?></a>
                            </li>
                        <?php } ?>
                        
                        <li class="page-item <?= $HalamanAktif >=$totalhalaman ? 'disable ' : '' ?>">
                            <a class="page-link" href="<?= htmlspecialchars(linkpaginasi($HalamanAktif + 1, $keyword, $kategori)) ?>"></a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</body>
</html>