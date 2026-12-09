<p>Logged in as <?php echo $user ?>. <a href="admin.php?action=logout">Log out</a></p>
<?php if ($msg != ''): ?><p class="msg"><?php echo $msg ?></p><?php endif ?>
<table>
<tr><th>#</th><th>Name</th><th>Message</th><th>IP</th><th></th></tr>
<?php foreach ($entries as $e): ?>
<tr<?php if (!$e['approved']): ?> class="hidden"<?php endif ?>><td><?php echo $e['id'] ?></td><td><?php echo $e['name'] ?></td><td><?php echo gb_excerpt($e['message'], 40) ?></td><td><?php echo $e['ip'] ?></td>
<td>
    <form method="POST" action="admin.php?action=hide" style="display:inline;">
        <input type="hidden" name="id" value="<?php echo $e['id'] ?>" />
        <input type="hidden" name="csrf" value="<?php echo gb_csrf_token(); ?>" />
        <button type="submit" style="background:none;border:none;color:#00f;cursor:pointer;">hide</button>
    </form>
    <form method="POST" action="admin.php?action=delete" style="display:inline;" onsubmit="return confirm('Delete?');">
        <input type="hidden" name="id" value="<?php echo $e['id'] ?>" />
        <input type="hidden" name="csrf" value="<?php echo gb_csrf_token(); ?>" />
        <button type="submit" style="background:none;border:none;color:#00f;cursor:pointer;">delete</button>
    </form>
</td></tr>
<?php endforeach ?>
</table>
