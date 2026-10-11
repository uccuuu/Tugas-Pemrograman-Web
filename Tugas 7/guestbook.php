<?php

declare(strict_types=1);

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

    <form method="post">
        <div>
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama">
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email">
        </div>

        <div>
            <label for="pesan">Pesan</label>
            <textarea id="pesan" name="pesan"></textarea>
        </div>

        <button type="submit">Kirim Pesan</button>
    </form>

</body>

</html>