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
        $pdo->exec("INSERT INTO users (username, password) VALUES ('" . $CONFIG['admin_user'] . "', '" . md5($CONFIG['admin_pass']) . "')");
    }
}

function db_query($sql, $params = null)
{
    $pdo = db();
    if ($params === null) {
        $res = $pdo->query($sql);
        if (!$res) {
            return [];
        }
        return $res->fetchAll(PDO::FETCH_ASSOC);
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function db_exec($sql, $params = null)
{
    $pdo = db();
    if ($params === null) {
        return $pdo->exec($sql);
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}

function db_escape($s)
{
    // old habit from the mysql_* days
    return str_replace("'", "''", $s);
}
