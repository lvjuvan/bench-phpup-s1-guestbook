<?php if ($msg != ''): ?><p class="msg"><?php echo gb_escape_html($msg) ?></p><?php endif ?>
<form method="post" action="admin.php?action=login">
<label>User <input name="username"></label>
<label>Password <input type="password" name="password"></label>
<button>Log in</button>
</form>
