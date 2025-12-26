<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa - CRUD PHP</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>✏️ Edit Data Mahasiswa</h1>
        </header>

        <div class="content">
            <?php
            include 'config/koneksi.php';

            $error = "";

            $id = isset($_GET['id']) ? $_GET['id'] : '';

            if (empty($id)) {
                header("Location: index.php");
                exit();
            }

            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $nim = $_POST['nim'];
                $nama = $_POST['nama'];
                $jurusan = $_POST['jurusan'];
                $email = $_POST['email'];

                if (empty($nim) || empty($nama) || empty($jurusan) || empty($email)) {
                    $error = "Semua field harus diisi!";
                } else {
                    $query = "UPDATE mahasiswa SET nim='$nim', nama='$nama', jurusan='$jurusan', email='$email' WHERE id='$id'";
                    
                    if ($koneksi->query($query) === TRUE) {
                        header("Location: index.php");
                        exit();
                    } else {
                        $error = "Error: " . $koneksi->error;
                    }
                }
            }

            $query = "SELECT * FROM mahasiswa WHERE id='$id'";
            $result = $koneksi->query($query);

            if ($result->num_rows == 0) {
                echo "<p>Data tidak ditemukan!</p>";
                echo "<a href='index.php' class='btn btn-secondary'>Kembali</a>";
                exit();
            }

            $data = $result->fetch_assoc();

            $koneksi->close();
            ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            <form method="POST" action="" class="form-input">
                <div class="form-group">
                    <label for="nim">NIM:</label>
                    <input type="text" id="nim" name="nim" value="<?php echo htmlspecialchars($data['nim']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="nama">Nama Lengkap:</label>
                    <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="jurusan">Jurusan:</label>
                    <input type="text" id="jurusan" name="jurusan" value="<?php echo htmlspecialchars($data['jurusan']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>

        <footer>
            <p>&copy; 2024 Sistem Manajemen Mahasiswa | Tugas Kuliah PHP Native</p>
        </footer>
    </div>
</body>
</html>
