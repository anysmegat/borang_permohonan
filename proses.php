<?php
session_start();

// Database connection
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "borang_permohonan"
);

// Check database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Check submit button
if (isset($_POST['submit'])) {

    // Get form information
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $tujuan = trim($_POST['tujuan']);

    // Check empty information
    if ($nama == "" || $email == "" || $tujuan == "") {

        $_SESSION['message'] = "Sila isi semua maklumat!";

        header("Location: index.php");
        exit();

    } else {

        // Insert information into database
        $sql = "INSERT INTO permohonan
                (nama, email, tujuan)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $nama,
            $email,
            $tujuan
        );

        if (mysqli_stmt_execute($stmt)) {

            // Store name using Session
            $_SESSION['nama'] = $nama;

            // Store name using Cookie for 7 days
            setcookie(
                "nama",
                $nama,
                time() + (7 * 24 * 60 * 60),
                "/"
            );

            $_SESSION['message'] =
                "Permohonan berjaya dihantar!";

            header("Location: index.php");
            exit();

        } else {

            echo "Error: " . mysqli_stmt_error($stmt);

        }

        mysqli_stmt_close($stmt);
    }
}

mysqli_close($conn);
?>