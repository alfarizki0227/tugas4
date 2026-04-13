<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Anggota Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php
require_once 'functions_anggota.php';

// Data anggota
$anggota_list = [
    ["id"=>"AGT-001","nama"=>"Budi Santoso","email"=>"budi@email.com","telepon"=>"0812","alamat"=>"Jakarta","tanggal_daftar"=>"2024-01-15","status"=>"Aktif","total_pinjaman"=>5],
    ["id"=>"AGT-002","nama"=>"Siti Aminah","email"=>"siti@email.com","telepon"=>"0823","alamat"=>"Bandung","tanggal_daftar"=>"2024-02-10","status"=>"Aktif","total_pinjaman"=>8],
    ["id"=>"AGT-003","nama"=>"Andi Saputra","email"=>"andi@email.com","telepon"=>"0834","alamat"=>"Surabaya","tanggal_daftar"=>"2024-03-05","status"=>"Non-Aktif","total_pinjaman"=>2],
    ["id"=>"AGT-004","nama"=>"Dewi Lestari","email"=>"dewi@email.com","telepon"=>"0845","alamat"=>"Jogja","tanggal_daftar"=>"2024-01-20","status"=>"Aktif","total_pinjaman"=>10],
    ["id"=>"AGT-005","nama"=>"Rizky Pratama","email"=>"rizky@email.com","telepon"=>"0856","alamat"=>"Semarang","tanggal_daftar"=>"2024-02-28","status"=>"Non-Aktif","total_pinjaman"=>1]
];

// BONUS: search
$keyword = $_GET['search'] ?? '';
if (!empty($keyword)) {
    $anggota_list = search_nama($anggota_list, $keyword);
}

// BONUS: sort
$anggota_list = sort_nama($anggota_list);

// Statistik
$total = hitung_total_anggota($anggota_list);
$aktif = hitung_anggota_aktif($anggota_list);
$nonaktif = $total - $aktif;
$rata = hitung_rata_rata_pinjaman($anggota_list);
$teraktif = cari_anggota_teraktif($anggota_list);

$aktif_list = filter_by_status($anggota_list, "Aktif");
$nonaktif_list = filter_by_status($anggota_list, "Non-Aktif");
?>

<div class="container mt-5">
    <h1 class="mb-4">📚 Sistem Anggota Perpustakaan</h1>

    <!-- SEARCH -->
    <form class="mb-3">
        <input type="text" name="search" class="form-control" placeholder="Cari nama..." value="<?= $keyword ?>">
    </form>

    <!-- Dashboard Statistik -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card p-3 bg-primary text-white">Total: <?= $total ?></div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 bg-success text-white">Aktif: <?= round(($aktif/$total)*100) ?>%</div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 bg-danger text-white">Non-Aktif: <?= round(($nonaktif/$total)*100) ?>%</div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 bg-warning">Rata-rata: <?= number_format($rata,1) ?></div>
        </div>
    </div>

    <!-- Tabel -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Daftar Anggota</div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>ID</th><th>Nama</th><th>Status</th><th>Pinjaman</th><th>Tanggal</th>
                </tr>
                <?php foreach($anggota_list as $a): ?>
                <tr>
                    <td><?= $a['id'] ?></td>
                    <td><?= $a['nama'] ?></td>
                    <td><?= $a['status'] ?></td>
                    <td><?= $a['total_pinjaman'] ?></td>
                    <td><?= format_tanggal_indo($a['tanggal_daftar']) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>

    <!-- Teraktif -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">Anggota Teraktif</div>
        <div class="card-body">
            <h5><?= $teraktif['nama'] ?></h5>
            <p>Total Pinjaman: <?= $teraktif['total_pinjaman'] ?></p>
        </div>
    </div>

    <!-- Aktif vs Non -->
    <div class="row">
        <div class="col-md-6">
            <h5>Anggota Aktif</h5>
            <ul class="list-group">
                <?php foreach($aktif_list as $a): ?>
                <li class="list-group-item"><?= $a['nama'] ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="col-md-6">
            <h5>Non-Aktif</h5>
            <ul class="list-group">
                <?php foreach($nonaktif_list as $a): ?>
                <li class="list-group-item"><?= $a['nama'] ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>

</body>
</html>