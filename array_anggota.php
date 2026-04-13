<?php
$anggota_list = [
    [
        "id" => "AGT-001",
        "nama" => "Budi Santoso",
        "email" => "budi@email.com",
        "telepon" => "081234567890",
        "alamat" => "Jakarta",
        "tanggal_daftar" => "2024-01-15",
        "status" => "Aktif",
        "total_pinjaman" => 5
    ],
    [
        "id" => "AGT-002",
        "nama" => "Siti Aminah",
        "email" => "siti@email.com",
        "telepon" => "082345678901",
        "alamat" => "Bandung",
        "tanggal_daftar" => "2024-02-10",
        "status" => "Aktif",
        "total_pinjaman" => 8
    ],
    [
        "id" => "AGT-003",
        "nama" => "Andi Saputra",
        "email" => "andi@email.com",
        "telepon" => "083456789012",
        "alamat" => "Surabaya",
        "tanggal_daftar" => "2024-03-05",
        "status" => "Non-Aktif",
        "total_pinjaman" => 2
    ],
    [
        "id" => "AGT-004",
        "nama" => "Dewi Lestari",
        "email" => "dewi@email.com",
        "telepon" => "084567890123",
        "alamat" => "Yogyakarta",
        "tanggal_daftar" => "2024-01-20",
        "status" => "Aktif",
        "total_pinjaman" => 10
    ],
    [
        "id" => "AGT-005",
        "nama" => "Rizky Pratama",
        "email" => "rizky@email.com",
        "telepon" => "085678901234",
        "alamat" => "Semarang",
        "tanggal_daftar" => "2024-02-28",
        "status" => "Non-Aktif",
        "total_pinjaman" => 1
    ]
];

// Perhitungan
$total = count($anggota_list);

$aktif = 0;
$nonaktif = 0;
$total_pinjaman = 0;
$teraktif = $anggota_list[0];

foreach ($anggota_list as $anggota) {
    if ($anggota['status'] == "Aktif") {
        $aktif++;
    } else {
        $nonaktif++;
    }

    $total_pinjaman += $anggota['total_pinjaman'];

    if ($anggota['total_pinjaman'] > $teraktif['total_pinjaman']) {
        $teraktif = $anggota;
    }
}

$rata = $total_pinjaman / $total;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Array Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

<h2>Statistik</h2>
<div class="row">
    <div class="col-md-3">Total: <?= $total ?></div>
    <div class="col-md-3">Aktif: <?= round(($aktif/$total)*100) ?>%</div>
    <div class="col-md-3">Non-Aktif: <?= round(($nonaktif/$total)*100) ?>%</div>
    <div class="col-md-3">Rata Pinjaman: <?= $rata ?></div>
</div>

<h2 class="mt-4">Tabel Anggota</h2>
<table class="table table-bordered">
<tr>
    <th>ID</th><th>Nama</th><th>Status</th><th>Pinjaman</th>
</tr>

<?php foreach($anggota_list as $a): ?>
<tr>
    <td><?= $a['id'] ?></td>
    <td><?= $a['nama'] ?></td>
    <td><?= $a['status'] ?></td>
    <td><?= $a['total_pinjaman'] ?></td>
</tr>
<?php endforeach; ?>

</table>

<h3>Teraktif: <?= $teraktif['nama'] ?> (<?= $teraktif['total_pinjaman'] ?>)</h3>

</div>
</body>
</html>