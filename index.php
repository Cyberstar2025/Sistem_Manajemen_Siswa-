<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Mahasiswa - CRUD PHP</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>📚 Sistem Manajemen Mahasiswa</h1>
            <p>Aplikasi CRUD menggunakan PHP Native & MySQL</p>
        </header>

        <div class="content">
            <?php
            include 'config/koneksi.php';

            $query = "SELECT * FROM mahasiswa ORDER BY created_at DESC";
            $result = $koneksi->query($query);

            if (!$result) {
                die("Query gagal: " . $koneksi->error);
            }
            ?>

            <div class="action-bar">
                <a href="tambah.php" class="btn btn-primary">+ Tambah Mahasiswa</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        $no = 1;
                        
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>" . htmlspecialchars($row['nim']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['jurusan']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td class='action-buttons'>";
                            echo "<a href='edit.php?id=" . $row['id'] . "' class='btn btn-warning'>Edit</a> ";
                            echo "<a href='hapus.php?id=" . $row['id'] . "' class='btn btn-danger' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data ini?\")'>Hapus</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center;'>Tidak ada data mahasiswa</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <div class="info">
                <p>Total Mahasiswa: <strong><?php echo $result->num_rows; ?></strong></p>
            </div>
        </div>

        <footer>
            <p>&copy; 2024 Sistem Manajemen Mahasiswa | Tugas Kuliah PHP Native</p>
        </footer>
    </div>

    <?php
    $koneksi->close();
    ?>
</body>
</html>
