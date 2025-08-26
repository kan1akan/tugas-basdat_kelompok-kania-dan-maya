<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "dataa_dosen";

$conn = mysqli_connect($host, $user, $pass, $db);


if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}


$nim = $_POST['nim'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$fakultas = $_POST['fakultas'];

$sql = "INSERT INTO mahasiswa (nim, nama, alamat, fakultas) 
        VALUES ('$nim', '$nama', '$alamat', '$fakultas')";

if (mysqli_query($conn, $sql)) {
    echo "Data berhasil ditambahkan!<br>";
    echo "<a href='dataa_dosen.php'>Kembali ke Daftar</a>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}


mysqli_close($conn);
?>