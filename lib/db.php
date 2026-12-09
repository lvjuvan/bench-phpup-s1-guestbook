<?php
// Database helpers. Everything goes through db_query() / db_exec().

function db()
{
    global $CONFIG, $__db;
    if (!isset($__db)) {
        $__db = new PDO('sqlite:' . $CONFIG['db_file']);
        $__db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);
        db_install($__db);
    }
    return $__db;
}

function db_install($pdo)
{
    global $CONFIG;
    $pdo->exec("CREATE TABLE IF NOT EXISTS entries (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, email TEXT, homepage TEXT, message TEXT, created INTEGER, approved INTEGER DEFAULT 1, ip TEXT)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT UNIQUE, password TEXT, last_login INTEGER)");
    $r = $pdo->query("SELECT COUNT(*) FROM users");
    if ($r->fetchColumn() == 0) {
        $hashed = password_hash($CONFIG['admin_pass'], PASSWORD_DEFAULT);
        $pdo->exec("INSERT INTO users (username, password) VALUES ('" . $CONFIG['admin_user'] . "', '" . $hashed . "')");
    }
}

function db_query($sql)
{
    $res = db()->query($sql);
    if (!$res) {
        return array();
    }
    return $res->fetchAll(PDO::FETCH_ASSOC);
}

function db_exec($sql)
{
    return db()->exec($sql);
}

function db_escape($s)
{
    // old habit from the mysql_* days
    return str_replace("'", "''", $s);
}
