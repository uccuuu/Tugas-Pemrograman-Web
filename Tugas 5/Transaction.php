<?php

declare(strict_types=1);

require_once './Transaction.php';

session_start();

if (!isset($_SESSION['balance'])) {
    $_SESSION['balance'] = 0.0;
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Keuangan</title>
</head>
<body>
    <main>
        <h1>Sistem Manajemen Keuangan Sederhana</h1>

        <p>
            Saldo saat ini:
            Rp<?= number_format((float) $_SESSION['balance'], 2, ',', '.') ?>
        </p>
    </main>
</body>
</html>