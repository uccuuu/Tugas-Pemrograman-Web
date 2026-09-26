<?php

declare(strict_types=1);

require_once './Transaction.php';

session_start();

if (!isset($_SESSION['balance'])) {
    $_SESSION['balance'] = 0.0;
}

if (!isset($_SESSION['transactions'])) {
    $_SESSION['transactions'] = [];
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postToken = $_POST['csrf_token'] ?? '';

    if (
        !is_string($postToken) ||
        !hash_equals($_SESSION['csrf_token'], $postToken)
    ) {
        die('Kesalahan Keamanan: Token CSRF tidak cocok.');
    }

    $typeInput = trim((string) ($_POST['type'] ?? ''));
    $amountInput = trim((string) ($_POST['amount'] ?? ''));

    $type = match ($typeInput) {
        'deposit' => 'deposit',
        'withdraw' => 'withdraw',
        default => null,
    };

    if ($type === null) {
        $errors[] = 'Jenis transaksi tidak valid.';
    }

    if (
        $amountInput === '' ||
        filter_var($amountInput, FILTER_VALIDATE_FLOAT) === false ||
        (float) $amountInput <= 0
    ) {
        $errors[] = 'Jumlah transaksi harus berupa angka desimal positif.';
    }

    if ($errors === [] && $type !== null) {
        $transaction = new Transaction(
            bin2hex(random_bytes(8)),
            $type,
            (float) $amountInput
        );

        if ($transaction->process()) {
            $_SESSION['transactions'][] = [
                'id' => $transaction->getId(),
                'type' => $transaction->getType(),
                'amount' => $transaction->getAmount(),
            ];

            $message = 'Transaksi berhasil diproses.';
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } else {
            $errors[] = 'Saldo tidak mencukupi untuk melakukan penarikan.';
        }
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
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
            Rp<?= e(number_format((float) $_SESSION['balance'], 2, ',', '.')) ?>
        </p>

        <?php if ($message !== ''): ?>
            <p><?= e($message) ?></p>
        <?php endif; ?>

        <?php if ($errors !== []): ?>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION['csrf_token']) ?>"
            >

            <div>
                <label for="type">Jenis Transaksi</label><br>

                <select id="type" name="type" required>
                    <option value="">Pilih transaksi</option>
                    <option value="deposit">Deposit</option>
                    <option value="withdraw">Penarikan</option>
                </select>
            </div>

            <br>

            <div>
                <label for="amount">Jumlah</label><br>

                <input
                    type="number"
                    id="amount"
                    name="amount"
                    min="0.01"
                    step="0.01"
                    required
                >
            </div>

            <br>



            <button type="submit">Proses Transaksi</button>
        </form>

        <h2>Riwayat Transaksi</h2>

        <?php if ($_SESSION['transactions'] === []): ?>
            <p>Belum ada transaksi.</p>
        <?php else: ?>
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['transactions'] as $item): ?>
                        <tr>
                            <td><?= e((string) $item['id']) ?></td>
                            <td><?= e((string) $item['type']) ?></td>
                            <td>
                                Rp<?= e(number_format((float) $item['amount'], 2, ',', '.')) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>