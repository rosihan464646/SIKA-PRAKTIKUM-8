<h1>Masuk ke SIKA</h1>
<?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif ?>
<form method="post" class="box"><?= Csrf::field() ?>
<label>Username <input name="username" required autocomplete="username"></label>
<label>Password <input type="password" name="password" required autocomplete="current-password"></label>
<button>Masuk</button></form>
