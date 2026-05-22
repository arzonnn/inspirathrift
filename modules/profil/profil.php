<?php
session_start();
require '../../includes/functions.php';

// cek login
if (!isset($_SESSION['auth'])) {
    header("Location: login.php");
    exit;
}

$id_admin = $_SESSION['auth']['id_admin'];

// ambil data admin
$stmt = $conn->prepare("SELECT username FROM admin WHERE id_admin = ?");
$stmt->bind_param("i", $id_admin);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// validasi
if (!$user) {
    die("Data admin tidak ditemukan");
}

$username = $user['username'];

if (isset($_POST['upload'])) {
    $result = uploadFotoProfil($conn, $id_admin);

    if ($result === true) {
        header("Location: profil.php");
        exit;
    } else {
        echo $result; // tampilkan error
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil</title>
    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <div class="card mx-auto text-center" style="width: 350px;">
        
        <div class="card-body">
           <!-- <img src="<?= $foto ?>" class="rounded-circle mb-3" width="120" height="120">
                <form method="POST" enctype="multipart/form-data">
                <input type="file" name="foto" class="form-control mb-2">
                <button type="submit" name="upload" class="btn btn-sm btn-primary">
                    Upload Foto
                </button>
            </form>-->

            <hr>
            <h5 class="card-title"><?= htmlspecialchars($username); ?></h5>
            <p class="text-muted">Admin</p>

           <!-- <a href="edit_profil.php" class="btn btn-primary btn-sm">Edit Profil</a> -->
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>

    </div>
</div>

</div>

</body>
</html>