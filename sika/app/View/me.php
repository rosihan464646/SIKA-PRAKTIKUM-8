<h1>Profil Saya</h1>
<?php if (!$m): ?><p>Akun belum terhubung ke data mahasiswa. Hubungi admin.</p><?php else: ?>
<?php $foto = 'assets/foto/' . basename($m['nim']) . '.jpeg'; // nama file = NIM ?>
<?php if (is_file(__DIR__ . '/../../public/' . $foto)): ?>
<p><img src="<?= e($foto) ?>" alt="Foto <?= e($m['nama']) ?>" width="160" style="max-width:100%;height:auto;border-radius:12px"></p>
<?php endif ?>
<dl class="box"><?php foreach ($m as $k => $v): ?><dt><?= e(ucwords(str_replace('_', ' ', $k))) ?></dt><dd><?= e($v) ?></dd><?php endforeach ?></dl>
<?php endif ?>
