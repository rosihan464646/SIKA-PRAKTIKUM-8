<h1><?= $edit ? 'Ubah' : 'Tambah' ?> <?= e($title) ?></h1>
<?php foreach ($errors as $err): ?><p class="error" role="alert"><?= e($err) ?></p><?php endforeach ?>
<form method="post" class="box"><?= Csrf::field() ?>
<?php foreach ($fields as $k => [$label, $rule]): ?><label><?= e($label) ?>
<?php if (is_array($rule)): ?><select name="<?= $k ?>" required><option value="">Pilih</option>
<?php foreach ($rule as $val => $text): ?><option value="<?= e($val) ?>" <?= (string) $val === (string) $data[$k] ? 'selected' : '' ?>><?= e($text) ?></option><?php endforeach ?></select>
<?php else: ?><input name="<?= $k ?>" type="<?= $rule === 'email' ? 'email' : 'text' ?>" value="<?= e($data[$k]) ?>" required <?= $edit && $k === $pk ? 'readonly' : '' ?>><?php endif ?>
</label><?php endforeach ?>
<button>Simpan</button> <a href="index.php?r=<?= $route ?>">Batal</a></form>
