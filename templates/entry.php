<div class="entry" id="e<?php echo $e['id'] ?>">
<span class="avatar"><?php echo gb_initials($e['name']) ?></span>
<strong><?php echo $e['name'] ?></strong> <?php echo gb_link_homepage($e['homepage']) ?>
<em><?php echo gb_format_date($e['created'], $config['date_format']) ?></em>
<p><?php echo $full ? nl2br($e['message']) : gb_excerpt($e['message']) ?></p>
<?php if (!$full): ?><a href="index.php?page=view&amp;id=<?php echo $e['id'] ?>">read (<?php echo gb_count_words($e['message']) ?> words)</a><?php endif ?>
</div>
