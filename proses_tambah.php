<?php
include 'config/koneksi.php';

$no_rm = $_POST['no_rm'];
$nama = $_POST['nama_pasien'];
$tgl = $_POST['tanggal_lahir'];
$jk = $_POST['jenis_kelamin'];
$alamat = $_POST['alamat'];
$keluhan = $_POST['keluhan'];
$diagnosis = $_POST['diagnosis'];
$terapi = $_POST['terapi'];
$dokter = $_POST['dokter'];
$tanggal = $_POST['tanggal_kunjungan'];

$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

move_uploaded_file($tmp,"assets/".$foto);

mysqli_query($conn,"
INSERT INTO pasien VALUES(
NULL,
'$no_rm',
'$nama',
'$tgl',
'$jk',
'$alamat',
'$keluhan',
'$diagnosis',
'$terapi',
'$dokter',
'$tanggal',
'$foto'
)
");

header("Location:data_pasien.php");
?>
