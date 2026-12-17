<?php require __DIR__.'/header.php'; ?>
<form method="post" class="panel">
<h2><?=e($title)?></h2><?php token() ?>
<?php if(isset($register)): ?><label><?=tr('Emri i plotë')?><input name="name" value="<?=e(field('name'))?>" required maxlength="100"></label>
<label><?=tr('Emri i përdoruesit')?><input name="username" autocomplete="username" required minlength="3" maxlength="32" placeholder="<?=tr('p.sh. arta_01')?>" value="<?=e(field('username'))?>"></label>
<?php require __DIR__.'/birth-field.php'; ?>
<label><?=tr('Email')?><input type="email" name="email" required value="<?=e(field('email'))?>"></label>
<?php else: ?>
<label><?=tr('Emri i përdoruesit ose emaili')?><input name="login" autocomplete="username" required maxlength="150" value="<?=e(field('login'))?>"></label>
<?php endif ?>
<label><?=tr('Fjalëkalimi')?><input type="password" name="password" required <?=isset($register)?'minlength="8" placeholder="'.tr('Të paktën 8 karaktere').'"':''?>></label>
<button><?=e($title)?></button>
<?=isset($register)?'<a href="login.php">'.tr('Kam llogari · Hyr').'</a>':'<a href="register.php">'.tr('Krijo llogari').'</a>'?>
</form><?php require __DIR__.'/footer.php'; ?>
