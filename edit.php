<?php
$conn = mysqli_connect("localhost", "root", "", "dataa_dosen");

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id");
$data = mysqli_fetch_assoc($result);


if (isset($_POST['update'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $fakultas = $_POST['fakultas'];

    mysqli_query($conn, "UPDATE mahasiswa SET nim='$nim', nama='$nama', alamat='$alamat', fakultas='$fakultas' WHERE id=$id");

    header("Location: dataa_dosen.php");
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

</head>
<div class="container mt-4">
    <h2>Edit Data Mahasiswa</h2>
    <form method="POST" class="mt-3">

        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="number" name="nim" class="form-control" value="<?= $data['nim']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <input type="text" name="alamat" class="form-control" value="<?= $data['alamat']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fakultas</label>
            <select name="fakultas" class="form-select" required>
                <option value="Rekayasa perangkat lunak" <?= ($data['fakultas'] == 'Rekayasa perangkat lunak') ? 'selected' : ''; ?>>Rekayasa perangkat lunak</option>
                <option value="Desain komunikasi visual" <?= ($data['fakultas'] == 'Desain komunikasi visual') ? 'selected' : ''; ?>>Desain komunikasi visual</option>
                <option value="Tekni instalasi Tenaga listrik" <?= ($data['fakultas'] == 'Tekni instalasi Tenaga listrik') ? 'selected' : ''; ?>>Tekni instalasi Tenaga listrik</option>
                <option value="Teknik kendaraan ringan" <?= ($data['fakultas'] == 'Teknik kendaraan ringan') ? 'selected' : ''; ?>>Teknik kendaraan ringan</option>
                <option value="Teknik sepeda motor" <?= ($data['fakultas'] == 'Teknik sepeda motor') ? 'selected' : ''; ?>>
                    Teknik sepeda motor</option>
            </select>
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update Data</button>
    </form>
</div>

</html>