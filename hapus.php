<?php
include 'config/koneksi.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($id)) {
    header("Location: index.php");
    exit();
}

$query = "DELETE FROM mahasiswa WHERE id='$id'";

if ($koneksi->query($query) === TRUE) {
    header("Location: index.php");
    exit();
} else {
    echo "Error menghapus data: " . $koneksi->error;
    echo "<br><a href='index.php'>Kembali ke halaman utama</a>";
}

$koneksi->close();
?>
