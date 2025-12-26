<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa - CRUD PHP</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>➕ Tambah Data Mahasiswa</h1>
        </header>

        <div class="content">
            <?php
            include 'config/koneksi.php';

            $message = "";
            $error = "";

            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $nim = $_POST['nim'];
                $nama = $_POST['nama'];
                $jurusan = $_POST['jurusan'];
                $email = $_POST['email'];

                if (empty($nim) || empty($nama) || empty($jurusan) || empty($email)) {
                    $error = "Semua field harus diisi!";
                } else {
                    $query = "INSERT INTO mahasiswa (nim, nama, jurusan, email) VALUES ('$nim', '$nama', '$jurusan', '$email')";
                    
                    if ($koneksi->query($query) === TRUE) {
                        header("Location: index.php");
                        exit();
                    } else {
                        $error = "Error: " . $koneksi->error;
                    }
                }
            }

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
                    <input type="text" id="nim" name="nim" placeholder="Contoh: 2021001" required>
                </div>

                <div class="form-group">
                    <label for="nama">Nama Lengkap:</label>
                    <input type="text" id="nama" name="nama" placeholder="Contoh: Ahmad Rizki" required>
                </div>

                <div class="form-group">
                    <label for="jurusan">Jurusan:</label>
                    <input type="text" id="jurusan" name="jurusan" placeholder="Contoh: Teknik Informatika" required>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" placeholder="Contoh: ahmad@email.com" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan</button>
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
