<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Pulang Awal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card shadow p-4">

                    <div class="d-flex justify-content-end gap-2 mb-3">

                        <button type="submit" form="borang" name="papar" value="session" formnovalidate class="btn btn-primary">
                            Session
                        </button>

                        <button type="submit" form="borang" name="papar" value="cookies" formnovalidate class="btn btn-primary">
                            Cookies
                        </button>

                        <button type="submit" form="borang" name="papar" value="mysql" formnovalidate class="btn btn-primary">
                            MySQL
                        </button>

                    </div>

                    <h2 class="text-center mb-4">
                        Borang Permohonan Pulang Awal
                    </h2>

                    <?php if ($message != "") { ?>

                        <div class="alert alert-info">
                            <?php echo htmlspecialchars($message); ?>
                        </div>

                    <?php } ?>

                    <form id="borang" action="proses.php" method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Nama <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="nama" class="form-control"
                                placeholder="Masukkan nama anda"
                                value="<?php echo htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>">

                            <?php if (isset($errors['nama'])) { ?>
                                <div class="text-danger small">
                                    <?php echo $errors['nama']; ?>
                                </div>
                            <?php } ?>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Email <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="email" class="form-control"
                                placeholder="Masukkan email anda"
                                value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">

                            <?php if (isset($errors['email'])) { ?>
                                <div class="text-danger small">
                                    <?php echo $errors['email']; ?>
                                </div>
                            <?php } ?>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Tujuan Permohonan <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="tujuan" class="form-control"
                                placeholder="Masukkan tujuan permohonan"
                                value="<?php echo htmlspecialchars($tujuan, ENT_QUOTES, 'UTF-8'); ?>">

                            <?php if (isset($errors['tujuan'])) { ?>
                                <div class="text-danger small">
                                    <?php echo $errors['tujuan']; ?>
                                </div>
                            <?php } ?>

                        </div>

                        <button type="submit" name="submit" class="btn btn-primary w-100">
                            Submit
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</body>
</html>