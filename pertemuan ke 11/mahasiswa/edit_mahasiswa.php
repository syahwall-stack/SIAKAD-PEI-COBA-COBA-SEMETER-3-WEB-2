<?php
declare(strict_types=1);

require_once __DIR__ . "/../../pertemuan ke 12/auth_check.php";
require_once __DIR__ . "/../../pertemuan ke 12/config/koneksi.php";

$id = $_GET['id'] ?? '';

$pesan = "Data Harus Terisi Semua";
$tipepesan = "Danger";
$status = null;

$sql = "SELECT * FROM tbl_mahasiswa WHERE Id_Mahasiswa= ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$daftarmahasiswa = $stmt->fetch(PDO::FETCH_ASSOC);
$Jurusandipilih = $_POST['Jurusan'] ?? $daftarmahasiswa["Jurusan"];

if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["Ubah"])){
    $NIM=trim($_POST['NIM']?? "");
    $Nama=trim($_POST['Nama_Mahasiswa']?? "");
    $Jurusan=trim($_POST['Jurusan']?? "");

if($NIM === "" || $Nama === "" || $Jurusan === ""){
    $pesan = "Semua Field Wajib Diisi.";
    $tipepesan = "Danger";
    $status = false;
}else{
    try{
        $sql = "UPDATE tbl_mahasiswa SET NIM = ?, Nama_Mahasiswa = ?, Jurusan = ? WHERE Id_Mahasiswa = ?";
        $stmt = $pdo -> prepare($sql);
        $stmt -> execute([$NIM,$Nama,$Jurusan,$id]);
        $pesan = "Perubahan data sukses";
        $tipepesan = "success";
        $status = true;
        } catch (PDOException $e){
            $pesan = "Adanya kegagalan dalam memasukan Data" . $e->getMessage();
            $tipepesan = "danger";
            $status = false;
    }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>
<body>
    <div class="container-fluid py-5">
        <div class="container bg-primary text-white p-3 border rounded-top-4">
            <h1>
                Edit Data Mahasiswa
            </h1>    
        </div>
        <form method="post">
            <div class="container p-3 border">
                <h5>
                    ID Mahasiswa
                </h5>
                <div class="input-group mb-2">
                    <input type="text" class="form-control" aria-label="ID_Mahasiswa" aria-describedby="addon-wrapping" value="<?= $daftarmahasiswa['Id_Mahasiswa'] ?>">
                </div>
                <h5>
                    NIM
                </h5>
                <div class="input-group mb-2">
                    <input type="text" class="form-control"  aria-label="NIM" aria-describedby="addon-wrapping" name="NIM" value="<?= $daftarmahasiswa['NIM'] ?>">
                </div>
                <h5>
                    Nama Mahasiswa
                </h5>
                <div class="input-group mb-2">
                    <input type="text" class="form-control"  aria-label="Nama_Mahasiswa" aria-describedby="addon-wrapping" name="Nama_Mahasiswa" value="<?= $daftarmahasiswa['Nama_Mahasiswa'] ?>">
                </div>
                <h5>
                    Jurusan
                </h5>
                <select class="form-select" aria-label="Jurusan" name="Jurusan">
                    <option value="" <?= $Jurusandipilih === "" ? "selected" : "" ?> disabled>-- Pilih Jurusan Mahasiswa --</option>
                    <option value="Teknologi Rekayasa Mekatronika" <?= $Jurusandipilih === "Teknologi Rekayasa Mekatronika" ? "selected" : "" ?>>Teknologi Rekayasa Mekatronika</option>
                    <option value="Teknologi Rekayasa Manufaktur"<?= $Jurusandipilih === "Teknologi Rekayasa Manufaktur" ? "selected" : "" ?>>Teknologi Rekayasa Manufaktur</option>
                    <option value="Teknologi listrik" <?= $Jurusandipilih === "Teknologi listrik" ? "selected" : "" ?>>Teknologi listrik</option>
                    <option value="Teknologi Rekayasa Perangkat Lunak" <?= $Jurusandipilih === "Teknologi Rekayasa Perangkat Lunak" ? "selected" : "" ?>>Teknologi Rekayasa Perangkat Lunak</option>
                </select>
            </div>
            <div class="container bg-primary d-flex justify-content-end p-2 border rounded-bottom-4">
                <button type="button" name="Batal" class="btn btn-danger m-1" data-bs-toggle ="modal" data-bs-target ="#Keluar" >Batal</button>
                <button type="submit" name="Ubah" class="btn btn-primary border m-1">Konfirmasi</button>
            </div>
        </form>
    </div>
    

    <?php if ($status === true) { ?>
    <div class="modal" id="modalBerhasil" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Berhasil Merubah Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            <div class="modal-body">
                <p><?= $pesan ?></p>
            </div>
                <div class="modal-footer">
                    <a href="data_mahasiswa.php" class=" btn btn-secondary">Close</a>
                </div>
            </div>
        </div>
    </div>

    <?php } elseif ($status === false) { ?>
    <div class="modal" id="modalGagal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Gagal Merubah Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p><?= $pesan ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">close</button>
            </div>
            </div>
        </div>
    </div>    
    <?php } ?>
        <div class="modal" id="Keluar" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Opsi Keluar</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah Yakin ingin keluar ? (apabila keluar maka data tidak akan berubah).</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-Primary" data-bs-dismiss="modal">Batal</button>
                        <a href="/pertemuan ke 11/mahasiswa/data_mahasiswa.php" type="button" class="btn btn-danger">Keluar</a>
                    </div>
                </div>
            </div>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    <?php if ($status === true)  { ?>
        <script>
            const modalBerhasil = new bootstrap.Modal(document.getElementById('modalBerhasil'));
            modalBerhasil.show();
        </script>
    <?php } elseif ($status === false) { ?>
        <script>
            const modalGagal = new bootstrap.Modal(document.getElementById('modalGagal'));
            modalGagal.show();
        </script>
    <?php } ?>
</body>
</html>
