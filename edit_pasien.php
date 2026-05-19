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

<title>Edit Pasien</title>

<link rel="stylesheet" href="assets/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="main-content">

<div class="form-container">

<h2>

<i class="fa-solid fa-pen-to-square"></i>
Edit Rekam Medis

</h2>

<form action="proses_edit.php"
method="POST"
enctype="multipart/form-data">

<input type="hidden"
name="id"
value="<?= $d['id']; ?>">

<div class="input-group">

<label>No RM</label>

<input type="text"
name="no_rm"
value="<?= $d['no_rm']; ?>">

</div>

<div class="input-group">

<label>Nama Pasien</label>

<input type="text"
name="nama_pasien"
value="<?= $d['nama_pasien']; ?>">

</div>

<div class="input-group">

<label>Diagnosis</label>

<textarea
name="diagnosis"><?= $d['diagnosis']; ?></textarea>

</div>

<div class="input-group">

<label>Terapi</label>

<textarea
name="terapi"><?= $d['terapi']; ?></textarea>

</div>

<div class="input-group">

<label>Dokter</label>

<input type="text"
name="dokter"
value="<?= $d['dokter']; ?>">

</div>

<div class="input-group">

<label>Ganti Foto</label>

<input type="file"
name="foto">

</div>

<button type="submit"
class="btn btn-edit">

<i class="fa-solid fa-floppy-disk"></i>
Update Data

</button>

</form>

</div>

</div>

</body>
</html>