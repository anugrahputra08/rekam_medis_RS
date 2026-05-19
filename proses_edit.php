<?php
include 'config/koneksi.php';

$id = $_POST['id'];
$no_rm = $_POST['no_rm'];
$nama = $_POST['nama_pasien'];
$diagnosis = $_POST['diagnosis'];
$terapi = $_POST['terapi'];
$dokter = $_POST['dokter'];

$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

if($foto != ""){

    move_uploaded_file($tmp,
    "assets/".$foto);

    mysqli_query($conn,"
    UPDATE pasien SET

    no_rm='$no_rm',
    nama_pasien='$nama',
    diagnosis='$diagnosis',
    terapi='$terapi',
    dokter='$dokter',
    foto='$foto'

    WHERE id='$id'
    ");

}else{

    mysqli_query($conn,"
    UPDATE pasien SET

    no_rm='$no_rm',
    nama_pasien='$nama',
    diagnosis='$diagnosis',
    terapi='$terapi',
    dokter='$dokter'

    WHERE id='$id'
    ");

}

header("Location:data_pasien.php");
?>