<?php if (count($errors) > 0): ?>
<ul class="errors"><?php foreach ($errors as $err): ?><li><?php echo $err ?></li><?php endforeach ?></ul>
<?php endif ?>
<form method="post" action="index.php?page=sign">
<label>Name <input name="name" value="<?php echo gb_escape_html($post['name']) ?>"></label>
<label>E-mail <input name="email" value="<?php echo gb_escape_html($post['email']) ?>"></label>
<label>Homepage <input name="homepage" value="<?php echo gb_escape_html($post['homepage']) ?>"></label>
<label>Message <textarea name="message"><?php echo gb_escape_html($post['message']) ?></textarea></label>
<button>Sign</button>
</form>
