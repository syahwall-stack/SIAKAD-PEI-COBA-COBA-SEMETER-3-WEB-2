<?php
declare(strict_types = 1);

require_once __DIR__ . "/config/koneksi.php";
$error = [];

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $Nama = trim($_POST['Nama']);
    $Username = trim($_POST['Username']);
    $Password = $_POST['Password'];
    $KonfirmasiPassword = $_POST['KonfirmasiPassword'];

    if($Nama === "" || $Password === "" || $Username === ""){
        $error[] = 'Name, Username And Password Should be field';
    }

    if(strlen($Password) < 8){
        $error[] = 'Password Must More That 8 character';
    }

    if($Password !== $KonfirmasiPassword){
        $error[] = 'Password not Macthing';
    }

    if(empty($error)){
        $Password_hash = password_hash($Password, PASSWORD_DEFAULT);
        $cek = $pdo -> prepare("SELECT id_users FROM tbl_users WHERE Username = :Username Limit 1");
        $cek -> execute(['Username'=>$Username]);
        if($cek->fetch()){
            $Error[] = "Username Sudah Dipakai";
        }

        $sql = "INSERT INTO tbl_users(Nama, Username ,Password, Role)
                VALUES (:Nama, :Username, :Password, :Role)";
        $stmt = $pdo->prepare($sql);
        $stmt-> execute(['Nama'=>$Nama,
                        'Username'=>$Username,
                        'Password'=>$Password_hash,
                        'Role'=> 'Mahasiswa'
                        ]);
        header("location: login.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register SIA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #0f2027; }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-8 col-md-6 col-lg-4">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h4 class="text-center mb-4">Daftar Akun</h4>
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap*</label>
                                <input type="text" name="Nama" class="form-control" value="<?= htmlspecialchars($Nama ?? "")?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Username*</label>
                                <input type="text" name="Username" class="form-control" value="<?= htmlspecialchars($Username ?? "") ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password*</label>
                                <input type="password" name="Password" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Konfirmasi Password*</label>
                                <input type="password" name="KonfirmasiPassword" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-warning w-100">Daftar</button>
                        <?php if(!empty($error)) {?>
                            <div class="alert alert-danger my-3">
                                    <p class="mb-0"><?= htmlspecialchars($error[0]) ?></p>
                            </div>
                        <?php }?>
                        </form>
                        <p class="text-center mt-3 mb-0">
                            Sudah punya akun? <a href="login.php">Login</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>