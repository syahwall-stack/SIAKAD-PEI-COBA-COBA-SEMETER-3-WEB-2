<?php
declare(strict_types=1);
require_once __DIR__ . "/config/session.php";
require_once __DIR__ . "/config/koneksi.php";
$error = [];

if($_SERVER['REQUEST_METHOD']==="POST"){
    $Username = trim($_POST['Username']);
    $Password = $_POST['Password'];
    
    if ($Username === "" || $Password === ""){
        $error[] = "Username and Password must be field";
    }

    if(empty($error)){
    $sql = "SELECT * FROM tbl_users WHERE Username = :Username Limit 1";
    $stmt = $pdo->prepare($sql);
    $stmt -> execute(['Username' => $Username]);
    $User = $stmt->fetch();
    
    if ($User && password_verify($Password, $User['Password'])){
    session_regenerate_id(true);
    $_SESSION['user_id'] = $User['id_user'];
    $_SESSION['nama'] = $User['Nama'];
    $_SESSION['username'] = $User['Username'];
    $_SESSION['role'] = $User['Role'];
    header ('location: ../pertemuan%20ke%2011/dashboard.php');
    exit;
    } else {
        $error[] = 'Password or Username Wrong';
    }
    }
}
?>


<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login SIA</title>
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
                            <h4 class="text-center mb-4">Login</h4>
                            <form method="post">
                                <div class="mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="Username" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="Password" class="form-control">
                                
                                <?php if (!empty($error)) { ?>
                                    <div class="alert alert-danger my-3">
                                        <p class="mb-0"> <?= htmlspecialchars($error[0]) ?> </p>
                                    </div> 
                                <?php } ?>
                                </div>
                                <button type="submit" class="btn btn-warning w-100">Login</button>
                            </form>
                            <p class="text-center mt-3 mb-0">
                                Belum punya akun? <a href="register.php">Daftar</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>