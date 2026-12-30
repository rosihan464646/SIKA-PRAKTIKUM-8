<?php
// php tools/make-user.php <username> <admin|dosen|mahasiswa> [nim|nidn]
if (PHP_SAPI !== 'cli') exit;
[, $username, $role, $ref] = $argv + [1 => '', 2 => '', 3 => null];
if ($username === '' || !in_array($role, ['admin', 'dosen', 'mahasiswa'], true) || ($role !== 'admin' && !$ref))
    exit("Pakai: php tools/make-user.php <username> <admin|dosen|mahasiswa> [nim|nidn]\n");
echo 'Password (min 8, akan terlihat saat diketik): ';
$pw = rtrim((string) fgets(STDIN), "\r\n");
if (strlen($pw) < 8) exit("Password terlalu pendek.\n");
require __DIR__ . '/../app/Core/Database.php';
$db = Database::connect(require __DIR__ . '/../config/config.php');
$db->prepare('INSERT INTO users (username,password_hash,role,nim,nidn) VALUES (?,?,?,?,?)')->execute(
    [$username, password_hash($pw, PASSWORD_DEFAULT), $role, $role === 'mahasiswa' ? $ref : null, $role === 'dosen' ? $ref : null]);
echo "Akun $username dibuat.\n";
