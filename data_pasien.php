<?php
session_start();
include 'config/koneksi.php';

$cari = "";

if(isset($_GET['cari'])){

    $cari = $_GET['cari'];

    $data = mysqli_query($conn,"
    SELECT * FROM pasien
    WHERE nama_pasien LIKE '%$cari%'
    ");

}else{

    $data = mysqli_query($conn,
    "SELECT * FROM pasien");

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Pasien</title>

<link rel="stylesheet" href="assets/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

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

    </ul>

</div>

<div class="main-content">

    <div class="table-container">

        <h2 style="margin-bottom:20px;">
            <i class="fa-solid fa-notes-medical"></i>
            Data Pasien
        </h2>

        <form method="GET">

            <div class="search-box">

                <input type="text"
                name="cari"
                value="<?= $cari; ?>"
                placeholder="Cari pasien...">

                <button type="submit">

                    <i class="fa-solid fa-magnifying-glass"></i>

                </button>

            </div>

        </form>

        <table>

            <tr>

                <th>No</th>
                <th>Foto</th>
                <th>No RM</th>
                <th>Nama</th>
                <th>Diagnosis</th>
                <th>Dokter</th>
                <th>Aksi</th>

            </tr>

            <?php
            $no=1;

            while($d=mysqli_fetch_array($data)){
            ?>

            <tr>

                <td><?= $no++; ?></td>

                <td>

                    <img src="assets/<?= $d['foto']; ?>">

                </td>

                <td><?= $d['no_rm']; ?></td>

                <td><?= $d['nama_pasien']; ?></td>

                <td><?= $d['diagnosis']; ?></td>

                <td><?= $d['dokter']; ?></td>

                <td>

                    <a href="detail_pasien.php?id=<?= $d['id']; ?>"
                    class="btn btn-detail">

                    Detail

                    </a>

                    <a href="edit_pasien.php?id=<?= $d['id']; ?>"
                    class="btn btn-edit">

                    Edit

                    </a>

                    <a href="hapus_pasien.php?id=<?= $d['id']; ?>"
                    class="btn btn-hapus"
                    onclick="return confirm('Yakin ingin menghapus data?')">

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