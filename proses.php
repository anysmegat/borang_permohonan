<?php
session_start();

// Database connection
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "borang_permohonan"
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Papar data Session, Cookies atau MySQL
if (isset($_POST['papar'])) {

    $pilihan = $_POST['papar'];

    $nama = '';
    $email = '';
    $tujuan = '';

    if ($pilihan == 'session') {

        $nama = $_SESSION['nama'] ?? '';
        $email = $_SESSION['email'] ?? '';
        $tujuan = $_SESSION['tujuan'] ?? '';

        $_SESSION['message'] = "Data daripada Session.";

    } elseif ($pilihan == 'cookies') {

        $nama = $_COOKIE['nama'] ?? '';
        $email = $_COOKIE['email'] ?? '';
        $tujuan = $_COOKIE['tujuan'] ?? '';

        $_SESSION['message'] = "Data daripada Cookies.";

    } elseif ($pilihan == 'mysql') {

        $result = mysqli_query(
            $conn,
            "SELECT * FROM permohonan ORDER BY id DESC LIMIT 1"
        );

        if ($row = mysqli_fetch_assoc($result)) {

            $nama = $row['nama'];
            $email = $row['email'];
            $tujuan = $row['tujuan'];

            $_SESSION['message'] = "Data daripada MySQL.";

        } else {

            $_SESSION['message'] = "Tiada data dalam MySQL.";
        }
    }

    $_SESSION['paparan_nama'] = $nama;
    $_SESSION['paparan_email'] = $email;
    $_SESSION['paparan_tujuan'] = $tujuan;

    mysqli_close($conn);

    header("Location: index.php");
    exit();
}

// Proses Submit
if (isset($_POST['submit'])) {

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $tujuan = trim($_POST['tujuan'] ?? '');

    $errors = [];

    // Validasi Nama
    if ($nama == '') {
        $errors['nama'] = "Nama wajib diisi.";
    }

    // Validasi Email
    if ($email == '') {
        $errors['email'] = "Email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Sila masukkan email yang betul.";
    }

    // Validasi Tujuan
    if ($tujuan == '') {
        $errors['tujuan'] = "Tujuan permohonan wajib diisi.";
    }

    // Jika terdapat kesalahan
    if (!empty($errors)) {

        $_SESSION['errors'] = $errors;
        $_SESSION['message'] = "Sila betulkan maklumat yang salah.";

        $_SESSION['paparan_nama'] = $nama;
        $_SESSION['paparan_email'] = $email;
        $_SESSION['paparan_tujuan'] = $tujuan;

        mysqli_close($conn);

        header("Location: index.php");
        exit();
    }

    // Semak rekod sedia ada
    $check = mysqli_query(
        $conn,
        "SELECT id FROM permohonan ORDER BY id DESC LIMIT 1"
    );

    $row = mysqli_fetch_assoc($check);

    if ($row) {

        $id = $row['id'];

        $sql = "UPDATE permohonan SET nama=?, email=?, tujuan=? WHERE id=?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssi",
            $nama,
            $email,
            $tujuan,
            $id
        );

    } else {

        $sql = "INSERT INTO permohonan (nama, email, tujuan) VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $nama,
            $email,
            $tujuan
        );
    }

    // Simpan data
    if (mysqli_stmt_execute($stmt)) {

        $_SESSION['nama'] = $nama;
        $_SESSION['email'] = $email;
        $_SESSION['tujuan'] = $tujuan;

        setcookie("nama", $nama, time() + 300, "/");
        setcookie("email", $email, time() + 300, "/");
        setcookie("tujuan", $tujuan, time() + 300, "/");

        $_SESSION['paparan_nama'] = $nama;
        $_SESSION['paparan_email'] = $email;
        $_SESSION['paparan_tujuan'] = $tujuan;

        $_SESSION['message'] = "Permohonan berjaya disimpan!";

    } else {

        $_SESSION['message'] = "Ralat: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);

    mysqli_close($conn);

    header("Location: index.php");
    exit();
}

mysqli_close($conn);
?>