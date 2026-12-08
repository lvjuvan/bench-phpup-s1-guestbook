<?php
session_start();
require 'config.php';
require 'lib/db.php';
require 'lib/functions.php';
require 'lib/entries.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';
$msg = '';

if ($action == 'login' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $u = gb_clean_input($_POST['username']);
    $rows = db_query("SELECT * FROM users WHERE username = :u", [':u' => $u]);
    $login_success = false;
    if (count($rows) > 0) {
        $stored = $rows[0]['password'];
        $plain = $_POST['password'];
        if (password_verify($plain, $stored)) {
            $login_success = true;
        } elseif ($stored === md5($plain)) {
            // upgrade legacy md5 hash
            $newHash = password_hash($plain, PASSWORD_DEFAULT);
            db_exec("UPDATE users SET password = :hash WHERE id = :id", [':hash' => $newHash, ':id' => $rows[0]['id']]);
            $login_success = true;
        }
        if ($login_success) {
            $_SESSION['admin'] = $rows[0]['username'];
            db_exec("UPDATE users SET last_login = :now WHERE id = :id", [':now' => gb_now(), ':id' => $rows[0]['id']]);
            $msg = 'Welcome back, ' . $rows[0]['username'] . '!';
        } else {
            $msg = 'Wrong username or password.';
        }
    } else {
        $msg = 'Wrong username or password.';
    }
} elseif ($action == 'logout') {
    unset($_SESSION['admin']);
    $msg = 'Logged out.';
}

if (empty($_SESSION['admin'])) {
    echo gb_render('layout', array('title' => 'Admin', 'content' => gb_render('login', array('msg' => $msg))));
    exit;
}

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($action == 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    entries_delete($_POST['id']);
    $msg = 'Entry ' . $_POST['id'] . ' deleted.';
} elseif ($action == 'hide' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    db_exec("UPDATE entries SET approved = 0 WHERE id = :id", [':id' => $_POST['id']]);
    $msg = 'Entry ' . $_POST['id'] . ' hidden.';
}

$entries = db_query("SELECT * FROM entries ORDER BY created DESC, id DESC");
echo gb_render('layout', array('title' => 'Admin', 'content' => gb_render('admin', array('entries' => $entries, 'msg' => $msg, 'user' => $_SESSION['admin']))));
