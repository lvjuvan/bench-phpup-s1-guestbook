<?php if (count($entries) == 0): ?>
<p>No entries yet. Be the first to <a href="index.php?page=sign">sign</a>!</p>
<?php else: ?>
<?php foreach ($entries as $e): ?>
<?php echo gb_render('entry', array('e' => $e, 'full' => false, 'config' => $config)) ?>
<?php endforeach ?>
<p class="pages">Page <?php echo $p ?> of <?php echo $pages ?>
<?php if ($p > 1): ?> <a href="index.php?p=<?php echo $p - 1 ?>">newer</a><?php endif ?>
<?php if ($p < $pages): ?> <a href="index.php?p=<?php echo $p + 1 ?>">older</a><?php endif ?>
</p>
<?php endif ?>
