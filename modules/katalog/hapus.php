<?php
session_start();
require_once '../../includes/functions.php';

if (!isset($_GET['id'])) {
    header("Location: katalog.php?msg=error");
    exit;
}

$id = $_GET['id'];

if(hapusKatalog($conn, $id)) {
    header("Location: katalog.php?msg=deleted");
} else {
    header("Location: katalog.php?msg=notfound");
}
exit;
?>
