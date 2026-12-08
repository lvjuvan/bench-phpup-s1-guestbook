<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title><?php echo gb_escape_html($title) ?></title></head>
<body>
<h1><?php echo gb_escape_html($title) ?></h1>
<nav><a href="index.php">Read</a> | <a href="index.php?page=sign">Sign</a> | <a href="index.php?page=search">Search</a></nav>
<?php echo $content ?>
<footer>Powered by Guestbook 1.3</footer>
</body>
</html>
