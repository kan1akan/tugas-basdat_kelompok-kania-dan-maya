<?php
$conn = mysqli_connect("localhost", "root", "", "dataa_dosen");


$id = $_GET['id'];


mysqli_query($conn, "DELETE FROM mahasiswa WHERE id=$id");

header("Location: dataa_dosen.php");
