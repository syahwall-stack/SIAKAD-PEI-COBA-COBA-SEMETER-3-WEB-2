<?php
require_once __DIR__ . '/../pertemuan ke 12/auth_check.php';
require_once __DIR__ . '/../pertemuan ke 12/config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary ">
        <div class="container-fluid border-bottom mx-3 py-2">
            <a class="navbar-brand border rounded-5 bg-primary text-white px-3" href="dashboard.php">Dashboard</a>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link active" aria-current="page" href="mahasiswa/data_mahasiswa.php">Data Mahasiswa</a>
                    <a class="nav-link" href="dosen/data_dosen.php">Data Dosen</a>
                    <a class="nav-link" href="matakuliah/data_matakuliah.php">Data Mata Kuliah</a>
                        <a class="nav-link" href="/SIAKAD/pertemuan ke 13/manajement/databarang.php">Data Barang</a>
                </div>
            </div>
            <h3>Dashboard PEI</h3>
        </div>
    </nav>
    
    <div class="container d-flex justify-content-center py-5">
        <div class="card mx-3" style="width: 18rem;">
            <div class="card-body">
                <h5 class="card-title">Mahasiswa</h5>
                <h6 class="card-subtitle mb-2 text-body-secondary">Informasi Mahasiswa</h6>
                <p class="card-text">Semua Informasi Tentang Mahasiswa Aktif PEI</p>
                <a href="mahasiswa/data_mahasiswa.php" class="card-link btn btn-primary ">Informasi Mahasiswa</a>
            </div>
        </div>
        <div class="card" style="width: 18rem;">
            <div class="card-body mx-3">
                <h5 class="card-title">Dosen</h5>
                <h6 class="card-subtitle mb-2 text-body-secondary">Informasi Mahasiswa</h6>
                <p class="card-text">Semua Informasi Tentang Dosen PEI</p>
                <a href="dosen/data_dosen.php" class="card-link btn btn-primary">Informasi Dosen</a>
            </div>
        </div>
        <div class="card mx-3" style="width: 18rem;">
            <div class="card-body">
                <h5 class="card-title">Mata Kuliah</h5>
                <h6 class="card-subtitle mb-2 text-body-secondary">Informasi Mata Kuliah</h6>
                <p class="card-text">Semua Informasi Tentang Mata Kuliah Yang Tersedia di PEI</p>
                <a href="matakuliah/data_matakuliah.php" class="card-link btn btn-primary">Informasi Mata Kuliah</a>
            </div>
        </div>
        <div class="card mx-3" style="width: 18rem;">
            <div class="card-body">
                <h5 class="card-title">Data Barang</h5>
                <h6 class="card-subtitle mb-2 text-body-secondary">Informasi Data Barang</h6>
                <p class="card-text">Semua Informasi Tentang Data Barang Yang Tersedia di PEI dan bisa dipinjam lewat manajement</p>
                <a href="/SIAKAD/pertemuan ke 13/manajement/databarang.php" class="card-link btn btn-primary">Informasi Data Barang</a>
            </div>
        </div>
    </div>
</body>
</html>