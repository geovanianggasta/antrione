<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>

<head>

    <title>Dashboard Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .sidebar {
            width: 220px;
            height: 100vh;
            background: #0d6efd;
            position: fixed;
            padding: 20px;
            color: white;
        }

        .content {
            margin-left: 240px;
            padding: 30px;
        }

        .card-box {
            border-radius: 20px;
            color: white;
            padding: 20px;
        }
    </style>

</head>

<body>

    <div class="sidebar">

        <h2>BANK</h2>
        <hr>

        <ul class="nav flex-column">

            <li class="nav-item mb-3">
                <a href="#" class="nav-link text-white">
                    Dashboard
                </a>
            </li>

            <li class="nav-item mb-3">
                <a href="#" class="nav-link text-white">
                    Data Antrian
                </a>
            </li>

            <li class="nav-item mb-3">
                <a href="logout.php"
                    class="nav-link text-white">
                    Logout
                </a>
            </li>

        </ul>

    </div>

    <div class="content">

        <h2>Dashboard Admin</h2>
        <p>Selamat datang Admin 👋</p>

        <div class="row mt-4">

            <div class="col-md-4">

                <div class="card-box bg-primary">

                    <h5>Total Antrian</h5>

                    <?php

                    $total = mysqli_query(
                        $conn,
                        "SELECT * FROM antrian"
                    );

                    echo mysqli_num_rows($total);

                    ?>

                </div>
            </div>

            <div class="col-md-4">

                <div class="card-box bg-success">

                    <h5>Antrian Menunggu</h5>

                    <?php

                    $tunggu = mysqli_query(
                        $conn,
                        "SELECT * FROM antrian
WHERE status='Menunggu'"
                    );

                    echo mysqli_num_rows($tunggu);

                    ?>

                </div>
            </div>

            <div class="col-md-4">

                <div class="card-box bg-warning">

                    <h5>Antrian Selesai</h5>

                    <?php

                    $selesai = mysqli_query(
                        $conn,
                        "SELECT * FROM antrian
WHERE status='Selesai'"
                    );

                    echo mysqli_num_rows($selesai);

                    ?>

                </div>
            </div>

        </div>

        <div class="card mt-4">

            <div class="card-header">
                Data Antrian
            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <tr>
                        <th>No</th>
                        <th>Nomor</th>
                        <th>Status</th>
                    </tr>

                    <?php

                    $data = mysqli_query(
                        $conn,
                        "SELECT * FROM antrian"
                    );

                    while ($d = mysqli_fetch_array($data)) {

                    ?>

                        <tr>

                            <td><?= $d['id_antrian']; ?></td>

                            <td><?= $d['nomor_antrian']; ?></td>

                            <td><?= $d['status']; ?></td>

                        </tr>

                    <?php } ?>

                </table>

            </div>
        </div>

    </div>

</body>

</html>