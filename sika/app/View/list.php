<h1><?= e($title) ?></h1>
<?php if ($admin): ?><p><a class="tombol" href="index.php?r=<?= $route ?>-form">Tambah <?= e($title) ?></a></p><?php endif ?>
<?php if (!empty($tambah)): ?><p><a class="tombol" href="index.php?r=my-krs-form">Isi KRS</a></p><?php endif ?>
<label>Cari <input type="search" id="cari"></label>
<?php if (!$rows): ?><p>Belum ada data.</p><?php else: ?>
<div class="scroll"><table id="tabel"><thead><tr>
<?php foreach (array_keys($rows[0]) as $h): ?><th><?= e(ucwords(str_replace('_', ' ', $h))) ?></th><?php endforeach ?>
<?php if ($admin): ?><th>Aksi</th><?php endif ?></tr></thead><tbody>
<?php foreach ($rows as $row): ?><tr>
<?php foreach ($row as $v): ?><td><?= e($v) ?></td><?php endforeach ?>
<?php if ($admin): ?><td>
<?php if (empty($noEdit)): ?><a href="index.php?r=<?= $route ?>-form&amp;id=<?= e(urlencode($row[$pk])) ?>">Ubah</a><?php endif ?>
<form method="post" action="index.php?r=<?= $route ?>-delete" data-confirm="Hapus data ini?"><?= Csrf::field() ?>
<input type="hidden" name="id" value="<?= e($row[$pk]) ?>"><button>Hapus</button></form></td><?php endif ?>
</tr><?php endforeach ?></tbody></table></div>
<p id="kosong" hidden>Data tidak ditemukan.</p>
<?php endif ?>
