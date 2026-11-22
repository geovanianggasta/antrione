<?php
include 'koneksi.php';

$data = mysqli_query(
    $conn,
    "SELECT * FROM antrian
     ORDER BY id_antrian ASC"
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body {
            background: #eef2f7;
            font-family: Poppins, sans-serif;
        }

        .box {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .1);
            margin-top: 80px;
        }
    </style>
</head>

<body>

<div class="container">

<div class="box">

<h2 class="text-center mb-4">Dashboard Petugas</h2>

<hr>

<table class="table table-bordered">
    <thead class="table-primary">
        <tr>
            <th>No Antrian</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php while ($row = mysqli_fetch_array($data)) { ?>
            <tr>
                <td style="font-size:22px; font-weight:bold;">
                    <?= $row['nomor_antrian'] ?>
                </td>

                <td>
                    <?php if ($row['status'] == 'Menunggu') { ?>
                        <span class="badge bg-warning">Menunggu</span>
                    <?php } elseif ($row['status'] == 'Dipanggil') { ?>
                        <span class="badge bg-primary">Dipanggil</span>
                    <?php } else { ?>
                        <span class="badge bg-success">Selesai</span>
                    <?php } ?>
                </td>

                <td>
                    <a href="aksi.php?panggil=<?= $row['id_antrian']; ?>"
                       class="btn btn-primary btn-sm">
                        Panggil
                    </a>

                    <a href="aksi.php?selesai=<?= $row['id_antrian']; ?>"
                       class="btn btn-success btn-sm">
                        Selesai
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

</div>

</div>

</body>
</html>