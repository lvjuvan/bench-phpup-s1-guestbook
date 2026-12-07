<p>Logged in as <?php echo $user ?>. <a href="admin.php?action=logout">Log out</a></p>
<?php if ($msg != ''): ?><p class="msg"><?php echo $msg ?></p><?php endif ?>
<table>
<tr><th>#</th><th>Name</th><th>Message</th><th>IP</th><th></th></tr>
<?php foreach ($entries as $e): ?>
<tr<?php if (!$e['approved']): ?> class="hidden"<?php endif ?>><td><?php echo $e['id'] ?></td><td><?php echo $e['name'] ?></td><td><?php echo gb_excerpt($e['message'], 40) ?></td><td><?php echo $e['ip'] ?></td>
<td><a href="admin.php?action=hide&amp;id=<?php echo $e['id'] ?>">hide</a> <a href="admin.php?action=delete&amp;id=<?php echo $e['id'] ?>" onclick="return confirm('Delete?')">delete</a></td></tr>
<?php endforeach ?>
</table>
