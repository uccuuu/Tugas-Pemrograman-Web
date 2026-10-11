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
        $guestBook->tambahPesan(
            $nama,
            $email,
            $pesan
        );

        $_SESSION['success'] = 'Pesan berhasil dikirim.';
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        header('Location: guestbook.php');
        exit;
    }
}

$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

$daftarPesan = $guestBook->ambilSemuaPesan();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Buku Tamu Perpustakaan</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        .container {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            padding: 25px;
            background-color: #ffffff;
            border-radius: 8px;
        }

        h1 {
            margin-top: 0;
            margin-bottom: 25px;
        }

        h2 {
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #cccccc;
            border-radius: 4px;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        button {
            padding: 10px 18px;
            border: none;
            border-radius: 4px;
            background-color: #333333;
            color: #ffffff;
            cursor: pointer;
            font-size: 14px;
        }

        button:hover {
            background-color: #555555;
        }

        .success {
            margin-bottom: 15px;
            padding: 12px;
            border-radius: 4px;
            background-color: #d4edda;
        }

        .error {
            margin-bottom: 15px;
            padding: 12px;
            border-radius: 4px;
            background-color: #f8d7da;
        }

        .error ul {
            margin: 0;
            padding-left: 20px;
        }

        .daftar-pesan {
            margin-top: 40px;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #dddddd;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #f0f0f0;
        }

        .pesan {
            white-space: pre-wrap;
            word-break: break-word;
        }
    </style>

</head>

<body>

    <div class="container">

        <h1>Buku Tamu Perpustakaan</h1>

        <?php if ($success !== ''): ?>

            <div class="success">
                <?= e($success) ?>
            </div>

        <?php endif; ?>

        <?php if (!empty($errors)): ?>

            <div class="error">

                <ul>

                    <?php foreach ($errors as $error): ?>

                        <li>
                            <?= e($error) ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>

        <form method="post">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION['csrf_token']) ?>"
            >

            <div class="form-group">

                <label for="nama">
                    Nama
                </label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="<?= e($nama) ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="email">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= e($email) ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="pesan">
                    Pesan
                </label>

                <textarea
                    id="pesan"
                    name="pesan"
                    minlength="5"
                    required
                ><?= e($pesan) ?></textarea>

            </div>

            <button type="submit">
                Kirim Pesan
            </button>

        </form>

        <div class="daftar-pesan">

            <h2>Daftar Pesan</h2>

            <?php if (empty($daftarPesan)): ?>

                <p>Belum ada pesan.</p>

            <?php else: ?>

                <table>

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

                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <td>
                                    <?= e($data['nama']) ?>
                                </td>

                                <td>
                                    <?= e($data['email']) ?>
                                </td>

                                <td class="pesan">
                                    <?= e($data['pesan']) ?>
                                </td>

                                <td>
                                    <?= e($data['tanggal_kirim']) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            <?php endif; ?>

        </div>

    </div>

</body>

</html>