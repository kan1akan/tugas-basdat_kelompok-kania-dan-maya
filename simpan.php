<?php
include 'dataa_dosen.php';
$no = 1;
$data = mysqli_query($koneksi, "SELECT * FROM tabeldosen");
?>

<h2>Data Mahasiswa</h2>
<a href="tambah.php">+ Tambah Data</a><br><br>
<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>#</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Fakultas</th>
        <th>Aksi</th>
    </tr>
    <?php while ($d = mysqli_fetch_array($data)) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['Nip']; ?></td>
            <td><?= $d['Nama']; ?></td>
            <td>-</td>
            <td><?= $d['Fakultas']; ?></td>
            <td>
                <a href="edit.php?id=<?= $d['id']; ?>">Edit</a> |
                <a href="hapus.php?id=<?= $d['id']; ?>" onclick="return confirm('Yakin?')">Hapus</a>
            </td>
        </tr>
    <?php
    }
    ?>
</table>