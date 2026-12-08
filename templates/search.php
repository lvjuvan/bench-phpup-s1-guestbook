<form method="get" action="index.php"><input type="hidden" name="page" value="search">
<input name="q" value="<?php echo gb_escape_html($q) ?>"> <button>Search</button></form>
<?php if ($q != ''): ?>
<p><?php echo count($results) ?> result(s) for "<?php echo gb_escape_html($q) ?>"</p>
<?php foreach ($results as $e): ?>
<?php echo gb_render('entry', array('e' => $e, 'full' => false, 'config' => $config)) ?>
<?php endforeach ?>
<?php endif ?>
