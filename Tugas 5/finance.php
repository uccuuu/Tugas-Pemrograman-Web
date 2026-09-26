<?php

declare(strict_types=1);

require_once './Transaction.php';

session_start();

if (!isset($_SESSION['balance'])) {
    $_SESSION['balance'] = 0.0;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = (string) ($_POST['type'] ?? '');
    $amount = (float) ($_POST['amount'] ?? 0);

    $transaction = new Transaction(
        bin2hex(random_bytes(8)),
        $type,
        $amount
    );

    if ($transaction->process()) {
        $message = 'Transaksi berhasil diproses.';
    } else {
        $message = 'Transaksi gagal diproses.';
    }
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

        <?php if ($message !== ''): ?>
            <p><?= $message ?></p>
        <?php endif; ?>

        <form method="post">
            <div>
                <label for="type">Jenis Transaksi</label>
                <select id="type" name="type" required>
                    <option value="">Pilih transaksi</option>
                    <option value="deposit">Deposit</option>
                    <option value="withdraw">Penarikan</option>
                </select>
            </div>

            <div>
                <label for="amount">Jumlah</label>
                <input
                    type="number"
                    id="amount"
                    name="amount"
                    min="0.01"
                    step="0.01"
                    required
                >
            </div>

            <button type="submit">Proses Transaksi</button>
        </form>
    </main>
</body>
</html>