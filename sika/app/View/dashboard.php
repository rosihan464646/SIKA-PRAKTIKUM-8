<h1>Dashboard</h1><div class="grid">
<?php foreach ($n as $label => $jumlah): ?><section class="box"><h2><?= e($label) ?></h2><p class="angka"><?= $jumlah ?></p></section><?php endforeach ?>
</div>
