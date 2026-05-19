<?php
session_start();
include 'config/koneksi.php';

$total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pasien"));
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Rekam Medis</title>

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
            <a href="#">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Jadwal</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="fa-solid fa-file-waveform"></i>
                <span>Laporan</span>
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

    <!-- TOPBAR -->

    <div class="topbar">

        <h1>Dashboard Rekam Medis</h1>

        <div class="profile">

            <img src="https://i.pravatar.cc/100">

            <div>
                <h4>Administrator</h4>
                <small>Online</small>
            </div>

        </div>

    </div>

    <!-- CARD -->

    <div class="cards">

        <div class="card">

            <h3>Total Pasien</h3>

            <h1><?= $total; ?></h1>

            <i class="fa-solid fa-user-injured"></i>

        </div>

        <div class="card">

            <h3>Dokter Aktif</h3>

            <h1>12</h1>

            <i class="fa-solid fa-user-doctor"></i>

        </div>

        <div class="card">

            <h3>Kunjungan Hari Ini</h3>

            <h1>25</h1>

            <i class="fa-solid fa-bed-pulse"></i>

        </div>

        <div class="card">

            <h3>Laporan Bulanan</h3>

            <h1>18</h1>

            <i class="fa-solid fa-file-medical"></i>

        </div>

    </div>

    <!-- TABLE -->

    <div class="table-container">

        <div class="search-box">

            <input type="text"
            placeholder="Cari data pasien...">

            <button>
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>

        </div>

        <table>

            <tr>

                <th>No RM</th>
                <th>Nama</th>
                <th>Diagnosis</th>
                <th>Dokter</th>
                <th>Aksi</th>

            </tr>

            <?php

            $data = mysqli_query($conn,
            "SELECT * FROM pasien");

            while($d=mysqli_fetch_array($data)){

            ?>

            <tr>

                <td><?= $d['no_rm']; ?></td>

                <td><?= $d['nama_pasien']; ?></td>

                <td><?= $d['diagnosis']; ?></td>

                <td><?= $d['dokter']; ?></td>

                <td>

                    <a href="#"
                    class="btn btn-detail">
                    Detail
                    </a>

                    <a href="#"
                    class="btn btn-edit">
                    Edit
                    </a>

                    <a href="#"
                    class="btn btn-hapus">
                    Hapus
                    </a>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>