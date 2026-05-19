<?php
include 'config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM pasien WHERE id='$id'");

$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>

<title>Detail Pasien</title>

<link rel="stylesheet" href="assets/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="main-content">

<div class="form-container">

    <h2>
        <i class="fa-solid fa-user"></i>
        Detail Rekam Medis
    </h2>

    <center>

        <img src="assets/<?= $d['foto']; ?>"
        style="
        width:150px;
        height:150px;
        border-radius:20px;
        object-fit:cover;
        margin-bottom:20px;
        ">

    </center>

    <div class="input-group">

        <label>No RM</label>

        <input type="text"
        value="<?= $d['no_rm']; ?>"
        readonly>

    </div>

    <div class="input-group">

        <label>Nama Pasien</label>

        <input type="text"
        value="<?= $d['nama_pasien']; ?>"
        readonly>

    </div>

    <div class="input-group">

        <label>Tanggal Lahir</label>

        <input type="text"
        value="<?= $d['tanggal_lahir']; ?>"
        readonly>

    </div>

    <div class="input-group">

        <label>Jenis Kelamin</label>

        <input type="text"
        value="<?= $d['jenis_kelamin']; ?>"
        readonly>

    </div>

    <div class="input-group">

        <label>Alamat</label>

        <textarea readonly><?= $d['alamat']; ?></textarea>

    </div>

    <div class="input-group">

        <label>Keluhan</label>

        <textarea readonly><?= $d['keluhan']; ?></textarea>

    </div>

    <div class="input-group">

        <label>Diagnosis</label>

        <textarea readonly><?= $d['diagnosis']; ?></textarea>

    </div>

    <div class="input-group">

        <label>Terapi</label>

        <textarea readonly><?= $d['terapi']; ?></textarea>

    </div>

    <div class="input-group">

        <label>Dokter</label>

        <input type="text"
        value="<?= $d['dokter']; ?>"
        readonly>

    </div>

</div>

</div>

</body>
</html>