<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/src/GuestBook.php';

$host = 'localhost';
$username = 'root';
$password = getenv('DB_PASSWORD') ?: '';
$dbname = 'perpustakaan';

try {
    $pdo = new PDO(
        "mysql:host=$host;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

    $pdo->exec(
        "CREATE DATABASE IF NOT EXISTS `$dbname`
        CHARACTER SET utf8mb4
        COLLATE utf8mb4_unicode_ci"
    );

    $pdo->exec("USE `$dbname`");

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS buku_tamu (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL,
            pesan TEXT NOT NULL,
            tanggal_kirim TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )"
    );
} catch (PDOException $e) {
    die('Koneksi database gagal.');
}

$guestBook = new GuestBook($pdo);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];
$nama = '';
$email = '';
$pesan = '';

function e(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');
    $csrfToken = $_POST['csrf_token'] ?? '';

    if (
        $csrfToken === '' ||
        !hash_equals($_SESSION['csrf_token'], $csrfToken)
    ) {
        $errors[] = 'Token CSRF tidak valid.';
    }

    if ($nama === '') {
        $errors[] = 'Nama tidak boleh kosong.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    if (mb_strlen($pesan) < 5) {
        $errors[] = 'Pesan minimal lima karakter.';
    }

    if (empty($errors)) {
        $guestBook->tambahPesan($nama, $email, $pesan);

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        $nama = '';
        $email = '';
        $pesan = '';
    }
}

$daftarPesan = $guestBook->ambilSemuaPesan();

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buku Tamu Perpustakaan</title>
</head>

<body>

    <h1>Buku Tamu Perpustakaan</h1>

    <?php if (!empty($errors)): ?>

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
            <label for="nama">Nama</label>

            <input
                type="text"
                id="nama"
                name="nama"
                value="<?= e($nama) ?>"
                required
            >
        </div>

        <div>
            <label for="email">Email</label>

            <input
                type="email"
                id="email"
                name="email"
                value="<?= e($email) ?>"
                required
            >
        </div>

        <div>
            <label for="pesan">Pesan</label>

            <textarea
                id="pesan"
                name="pesan"
                minlength="5"
                required
            ><?= e($pesan) ?></textarea>
        </div>

        <button type="submit">Kirim Pesan</button>

    </form>

    <h2>Daftar Pesan</h2>

    <?php if (empty($daftarPesan)): ?>

        <p>Belum ada pesan.</p>

    <?php else: ?>

        <table border="1">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Pesan</th>
                    <th>Tanggal Kirim</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($daftarPesan as $index => $data): ?>

                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= e($data['nama']) ?></td>
                        <td><?= e($data['email']) ?></td>
                        <td><?= e($data['pesan']) ?></td>
                        <td><?= e($data['tanggal_kirim']) ?></td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

</body>

</html>