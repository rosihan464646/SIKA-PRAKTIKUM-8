<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>SIKA</title><link rel="stylesheet" href="assets/style.css"></head><body>
<?php if (Auth::user()): ?>
<nav><strong>SIKA</strong>
<?php $menu = ['dashboard' => 'Dashboard'] + (Auth::is('mahasiswa')
    ? ['me' => 'Profil Saya', 'my-krs' => 'KRS Saya', 'mk' => 'Mata Kuliah']
    : ['mhs' => 'Mahasiswa', 'dosen' => 'Dosen', 'mk' => 'Mata Kuliah', 'krs' => 'KRS']);
foreach ($menu as $k => $v): ?><a href="index.php?r=<?= $k ?>" <?= ($_GET['r'] ?? 'dashboard') === $k ? 'aria-current="page"' : '' ?>><?= $v ?></a><?php endforeach ?>
<form method="post" action="index.php?r=logout"><?= Csrf::field() ?><button>Keluar (<?= e(Auth::user()['username']) ?>)</button></form>
</nav>
<?php endif ?>
<main>
