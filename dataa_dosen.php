<?php
$conn = mysqli_connect("localhost", "root", "", "dataa_dosen");

$result = mysqli_query($conn, "SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h2>Input Data Mahasiswa</h2>
        <form action="tambah.php" method="POST">

            <div class="mb-3">
                <label class="form-label">NIM</label>
                <input type="number" name="nim" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Fakultas</label>
                <select name="fakultas" class="form-select" required>
                    <option value="">-- Pilih Fakultas --</option>
                    <option value="Rekayasa perangkat lunak">Rekayasa perangkat lunak</option>
                    <option value="Desain komunikasi visual">Desain komunikasi visual</option>
                    <option value="Tekni instalasi Tenaga listrik">Tekni instalasi Tenaga listrik</option>
                    <option value="Teknik kendaraan ringan">Teknik kendaraan ringan</option>
                    <option value="Teknik sepeda motor">Teknik sepeda motor</option>
                </select>
            </div>


            <button type="submit" class="btn btn-primary">Simpan Data</button>

        </form>

        <h2>Data Mahasiswa</h2>
        <table class="table table-bordered table-striped">

            <tr>
                <th>#</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Fakultas</th>
                <th>Aksi</th>
            </tr>
            <?php $no = 1;
            while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['nim']; ?></td>
                    <td><?= $row['nama']; ?></td>
                    <td><?= $row['alamat']; ?></td>
                    <td><?= $row['fakultas']; ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin hapus data?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

</body>

</html>