<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Pasien</title>

<link rel="stylesheet" href="assets/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">
        <i class="fa-solid fa-hospital"></i>
        <h2>MedCare</h2>
    </div>

    <ul class="menu">

        <li>
            <a href="dashboard.php">
                <i class="fa-solid fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="tambah_pasien.php">
                <i class="fa-solid fa-user-plus"></i>
                <span>Tambah Pasien</span>
            </a>
        </li>

        <li>
            <a href="data_pasien.php">
                <i class="fa-solid fa-notes-medical"></i>
                <span>Data Pasien</span>
            </a>
        </li>

        <li>
            <a href="logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>
        </li>

    </ul>

</div>

<!-- MAIN -->

<div class="main-content">

    <div class="form-container">

        <h2>
            <i class="fa-solid fa-user-plus"></i>
            Tambah Rekam Medis
        </h2>

        <form action="proses_tambah.php"
        method="POST"
        enctype="multipart/form-data">

            <div class="input-group">
                <label>No RM</label>
                <input type="text"
                name="no_rm"
                required>
            </div>

            <div class="input-group">
                <label>Nama Pasien</label>
                <input type="text"
                name="nama_pasien"
                required>
            </div>

            <div class="input-group">
                <label>Tanggal Lahir</label>
                <input type="date"
                name="tanggal_lahir">
            </div>

            <div class="input-group">
                <label>Jenis Kelamin</label>

                <select name="jenis_kelamin">

                    <option>Laki-laki</option>
                    <option>Perempuan</option>

                </select>

            </div>

            <div class="input-group">
                <label>Alamat</label>

                <textarea name="alamat"></textarea>
            </div>

            <div class="input-group">
                <label>Keluhan</label>

                <textarea name="keluhan"></textarea>
            </div>

            <div class="input-group">
                <label>Diagnosis</label>

                <textarea name="diagnosis"></textarea>
            </div>

            <div class="input-group">
                <label>Terapi</label>

                <textarea name="terapi"></textarea>
            </div>

            <div class="input-group">
                <label>Dokter</label>

                <input type="text"
                name="dokter">
            </div>

            <div class="input-group">
                <label>Tanggal Kunjungan</label>

                <input type="date"
                name="tanggal_kunjungan">
            </div>

            <div class="input-group">
                <label>Upload Foto</label>

                <input type="file"
                name="foto">
            </div>

            <button type="submit"
            class="btn btn-detail">

                <i class="fa-solid fa-floppy-disk"></i>
                Simpan Data

            </button>

        </form>

    </div>

</div>

</body>
</html>