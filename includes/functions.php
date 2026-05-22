<?php
require_once __DIR__ . '/../lib/koneksi.php';


$base_url = "http://localhost/inspirathrift/";

function rupiah($value) {
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function currentUserRole() {
    if (isset($_SESSION['auth'])) {
        return 'admin';
    }

    if (isset($_SESSION['host'])) {
        return 'host';
    }

    return 'guest';
}

function requireAdmin() {
    global $base_url;

    if (!isset($_SESSION['auth'])) {
        header("Location: " . $base_url . "login.php");
        exit;
    }
}

function requireHost() {
    global $base_url;

    if (!isset($_SESSION['host'])) {
        header("Location: " . $base_url . "host/login.php");
        exit;
    }
}

function statusBadgeClass($status) {
    $status = strtolower(trim((string) $status));

    if (in_array($status, ['live', 'sold', 'terjual', 'selesai'], true)) {
        return 'success';
    }

    if (in_array($status, ['pending', 'proses', 'draft'], true)) {
        return 'warning';
    }

    if (in_array($status, ['cancel', 'batal'], true)) {
        return 'danger';
    }

    return 'secondary';
}

function getAllHosts($conn) {
    $result = $conn->query("SELECT * FROM host ORDER BY nama_host ASC");
    return $result ?: [];
}

function registerHost($nama_host, $password) {
    global $conn;

    $stmt = $conn->prepare("SELECT id_host FROM host WHERE nama_host = ?");
    $stmt->bind_param("s", $nama_host);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        return "Nama host sudah digunakan!";
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO host (nama_host, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $nama_host, $hash);

    return $stmt->execute() ? true : "Gagal daftar host!";
}

function getDashboardStats($conn) {
    $stats = [
        'total_katalog' => 0,
        'total_rekapan' => 0,
        'total_host' => 0,
        'total_omzet' => 0,
        'total_hpp' => 0,
        'total_profit' => 0,
        'live_count' => 0,
    ];

    $queries = [
        'total_katalog' => "SELECT COUNT(*) AS total FROM katalog",
        'total_rekapan' => "SELECT COUNT(*) AS total FROM rekapan",
        'total_host' => "SELECT COUNT(*) AS total FROM host",
        'live_count' => "SELECT COUNT(*) AS total FROM rekapan WHERE LOWER(status) IN ('live','sold','terjual','selesai')",
    ];

    foreach ($queries as $key => $sql) {
        $result = $conn->query($sql);
        if ($result && $row = $result->fetch_assoc()) {
            $stats[$key] = (int) $row['total'];
        }
    }

    $result = $conn->query("SELECT COALESCE(SUM(harga), 0) AS omzet, COALESCE(SUM(hpp), 0) AS hpp FROM rekapan");
    if ($result && $row = $result->fetch_assoc()) {
        $stats['total_omzet'] = (float) $row['omzet'];
        $stats['total_hpp'] = (float) $row['hpp'];
        $stats['total_profit'] = $stats['total_omzet'] - $stats['total_hpp'];
    }

    return $stats;
}

function getLatestKatalog($conn, $limit = 4) {
    $stmt = $conn->prepare("SELECT * FROM katalog ORDER BY id_katalog DESC LIMIT ?");
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    return $stmt->get_result();
}

function getLatestRekapan($conn, $limit = 5) {
    $stmt = $conn->prepare("SELECT r.*, a.username AS admin_name, h.nama_host, k.nama_barang, k.merk
                            FROM rekapan r
                            LEFT JOIN admin a ON r.id_admin = a.id_admin
                            LEFT JOIN host h ON r.id_host = h.id_host
                            LEFT JOIN katalog k ON r.id_katalog = k.id_katalog
                            ORDER BY r.id_rekapan DESC
                            LIMIT ?");
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    return $stmt->get_result();
}
// ✅ Fungsi login admin
function loginUser($username, $password) {
    global $conn;

    if (!$conn) {
        die("Database connection not available");
    }

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['auth'] = [
                "id_admin" => $row['id_admin'],
                "username" => $row['username']
            ];
            return true;
        }
    }
    return false;
}


// ✅ Fungsi register admin
function registerUser($username, $password) {
    global $conn;

    // cek username sudah ada?
    $stmt = $conn->prepare("SELECT id_admin FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        return "Username sudah digunakan!";
    }

    // hash password
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // insert admin baru
    $stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hash);

    if ($stmt->execute()) {
        return true;
    } else {
        return "Gagal daftar admin!";
    }
}

//katalog
// Tambah katalog
function tambahKatalog($conn, $nama_barang, $merk, $harga, $size, $foto = null) {
    $sql = "INSERT INTO katalog (nama_barang, merk, harga, size, foto) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiss", $nama_barang, $merk, $harga, $size, $foto);
    return $stmt->execute();
}

function editKatalog($conn, $id, $nama_barang, $merk, $harga, $size, $foto = null) {
    if ($foto) {
        $sql = "UPDATE katalog SET nama_barang=?, merk=?, harga=?, size=?, foto=? WHERE id_katalog=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssissi", $nama_barang, $merk, $harga, $size, $foto, $id);
    } else {
        $sql = "UPDATE katalog SET nama_barang=?, merk=?, harga=?, size=? WHERE id_katalog=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssisi", $nama_barang, $merk, $harga, $size, $id);
    }
    return $stmt->execute();
}

function getAllKatalog($conn) {
    $result = $conn->query("SELECT * FROM katalog ORDER BY id_katalog DESC");
    return $result;
}


// Ambil satu katalog berdasarkan id
function getKatalogById($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM katalog WHERE id_katalog=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

/**
 * Hapus katalog beserta fotonya
 */
function hapusKatalog($conn, $id) {
    // Ambil data dulu untuk cek foto
    $stmt = $conn->prepare("SELECT foto FROM katalog WHERE id_katalog = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 0) {
        return false; // data tidak ada
    }

    $row = $result->fetch_assoc();

    // Hapus file foto jika ada
    if(!empty($row['foto'])) {
        $filePath = '../../uploads/' . $row['foto'];
        if(file_exists($filePath)) {
            unlink($filePath);
        }
    }

    // Hapus data dari database
    $stmt = $conn->prepare("DELETE FROM katalog WHERE id_katalog = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    return true;
}


// Fungsi ambil semua data rekapan
function getAllRekapan($conn) {
    $query = "SELECT r.*, a.username AS admin_name, h.nama_host, k.nama_barang, k.merk
              FROM rekapan r
              LEFT JOIN admin a ON r.id_admin = a.id_admin
              LEFT JOIN host h ON r.id_host = h.id_host
              LEFT JOIN katalog k ON r.id_katalog = k.id_katalog
              ORDER BY r.id_rekapan DESC";
    $result = $conn->query($query);

    $data = [];
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    return $data;
}

// Profil
function uploadFotoProfil($conn, $id_admin) {
    if (!isset($_FILES['foto']) || $_FILES['foto']['error'] === 4) {
        return false; // tidak ada file diupload
    }

    $namaFile = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    // validasi ekstensi
    $allowed = ['jpg','jpeg','png'];
    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        return "Format harus JPG/JPEG/PNG";
    }

    // rename biar gak bentrok
    $namaBaru = uniqid() . '.' . $ext;

    // upload
    if (move_uploaded_file($tmp, "../../uploads/" . $namaBaru)) {

        // update database
        $stmt = $conn->prepare("UPDATE admin SET foto=? WHERE id_admin=?");
        $stmt->bind_param("si", $namaBaru, $id_admin);
        $stmt->execute();

        return true;
    }
// ambil foto lama dulu
$stmt = $conn->prepare("SELECT foto FROM admin WHERE id_admin=?");
$stmt->bind_param("i", $id_admin);
$stmt->execute();
$old = $stmt->get_result()->fetch_assoc();

if (!empty($old['foto'])) {
    unlink("../../uploads/" . $old['foto']);
}
    return "Upload gagal";
}

function loginHost($nama_host, $password) {
    global $conn;

    $stmt = $conn->prepare("SELECT * FROM host WHERE nama_host = ?");
    $stmt->bind_param("s", $nama_host);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['host'] = [
                "id_host" => $row['id_host'],
                "nama_host" => $row['nama_host']
            ];
            return true;
        }
    }
    return false;
}

function getRekapanByHost($conn, $id_host) {
    $stmt = $conn->prepare("SELECT r.*, a.username AS admin_name, h.nama_host, k.nama_barang, k.merk
                            FROM rekapan r
                            LEFT JOIN admin a ON r.id_admin = a.id_admin
                            LEFT JOIN host h ON r.id_host = h.id_host
                            LEFT JOIN katalog k ON r.id_katalog = k.id_katalog
                            WHERE r.id_host = ?
                            ORDER BY r.tanggal DESC, r.id_rekapan DESC");
    $stmt->bind_param("i", $id_host);
    $stmt->execute();
    return $stmt->get_result();
}
