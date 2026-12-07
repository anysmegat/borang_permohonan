<?php
session_start();

$message = "";

if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow p-4">

                <h2 class="text-center mb-4">
                    Borang Permohonan
                </h2>

                <!-- Display message -->
                <?php if ($message != "") { ?>
                    <div class="alert alert-info">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php } ?>

                <!-- Display cookie -->
                <?php if (isset($_COOKIE['nama'])) { ?>
                    <div class="alert alert-success">
                        Welcome back,
                        <?php echo htmlspecialchars($_COOKIE['nama']); ?>!
                    </div>
                <?php } ?>

                <form action="proses.php" method="POST">

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama"
                               class="form-control"
                               placeholder="Masukkan nama anda"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                               class="form-control"
                               placeholder="Masukkan email anda"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tujuan Permohonan</label>
                        <input type="text" name="tujuan"
                               class="form-control"
                               placeholder="Masukkan tujuan permohonan"
                               required>
                    </div>

                    <button type="submit" name="submit"
                            class="btn btn-primary w-100">
                        Hantar Permohonan
                    </button>

                    <button type="reset"
                            class="btn btn-secondary w-100 mt-2">
                        Reset
                    </button>

                </form>

            </div>
        </div>
    </div>

</div>

</body>
</html>