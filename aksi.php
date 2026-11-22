<?php

session_start();

include 'koneksi.php';



// ====================================
// LOGIN ADMIN
// ====================================

if(isset($_POST['login_admin'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM admin
    WHERE username='$username'
    AND password='$password'");

    if(mysqli_num_rows($query) > 0){

        $_SESSION['admin'] = $username;

        header("Location: admin.php");
        exit;

    }else{

        echo "Login admin gagal 😭";

    }

}



// ====================================
// LOGIN PETUGAS
// ====================================

if(isset($_POST['login_petugas'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM petugas
    WHERE username='$username'
    AND password='$password'");

    if(mysqli_num_rows($query) > 0){

        $_SESSION['petugas'] = $username;

        header("Location: petugas.php");
        exit;

    }else{

        echo "Login petugas gagal 😭";

    }

}



// ====================================
// LOGIN NASABAH
// ====================================

if(isset($_POST['login_nasabah'])){

    $nama = $_POST['nama_nasabah'];
    $hp   = $_POST['no_hp'];

    $query = mysqli_query($conn,
    "SELECT * FROM nasabah
    WHERE nama_nasabah='$nama'
    AND no_hp='$hp'");

    if(mysqli_num_rows($query) > 0){

        $_SESSION['nasabah'] = $nama;

        header("Location: ambilAntrian.php");
        exit;

    }else{

        echo "Login nasabah gagal 😭";

    }

}



// ====================================
// AMBIL ANTRIAN
// ====================================

if(isset($_POST['ambil_antrian'])){

    $layanan = $_POST['layanan'];

    // AMBIL ID NASABAH DARI SESSION
    $nama = $_SESSION['nasabah'];

    $nasabah = mysqli_query($conn,
    "SELECT * FROM nasabah
    WHERE nama_nasabah='$nama'");

    $n = mysqli_fetch_array($nasabah);

    $id_nasabah = $n['id_nasabah'];



    // CEK ID LAYANAN
    if($layanan == "Teller"){

        $id_layanan = 1;

    }else{

        $id_layanan = 2;

    }



    // HITUNG TOTAL
    $cek = mysqli_query($conn,
    "SELECT * FROM antrian");

    $total = mysqli_num_rows($cek) + 1;

    // FORMAT NOMOR
    $nomor =
    "A" .
    str_pad($total, 3, "0", STR_PAD_LEFT);



    // INSERT
    $insert = mysqli_query($conn,
    "INSERT INTO antrian(
        nomor_antrian,
        waktu_ambil,
        status,
        id_nasabah,
        id_layanan
    ) VALUES(
        '$nomor',
        NOW(),
        'Menunggu',
        '$id_nasabah',
        '$id_layanan'
    )");



    if($insert){

        header("Location: cekAntrian.php");
        exit;

    }else{

        echo mysqli_error($conn);

    }

}



// ====================================
// PANGGIL ANTRIAN
// ====================================

if(isset($_GET['panggil'])){

    $id = $_GET['panggil'];

    mysqli_query($conn,
    "UPDATE antrian
    SET status='Dipanggil'
    WHERE id_antrian='$id'");

    header("Location: petugas.php");
    exit;

}



// ====================================
// SELESAI ANTRIAN
// ====================================

if(isset($_GET['selesai'])){

    $id = $_GET['selesai'];

    mysqli_query($conn,
    "UPDATE antrian
    SET status='Selesai'
    WHERE id_antrian='$id'");

    header("Location: petugas.php");
    exit;

}

?>