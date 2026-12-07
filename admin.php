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
    $p = md5($_POST['password']);
    $rows = db_query("SELECT * FROM users WHERE username = '" . $u . "' AND password = '" . $p . "'");
    if (count($rows) > 0) {
        $_SESSION['admin'] = $rows[0]['username'];
        db_exec("UPDATE users SET last_login = " . gb_now() . " WHERE id = " . $rows[0]['id']);
        $msg = 'Welcome back, ' . $rows[0]['username'] . '!';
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

if ($action == 'delete' && isset($_GET['id'])) {
    entries_delete($_GET['id']);
    $msg = 'Entry ' . $_GET['id'] . ' deleted.';
} elseif ($action == 'hide' && isset($_GET['id'])) {
    db_exec("UPDATE entries SET approved = 0 WHERE id = " . $_GET['id']);
    $msg = 'Entry ' . $_GET['id'] . ' hidden.';
}

$entries = db_query("SELECT * FROM entries ORDER BY created DESC, id DESC");
echo gb_render('layout', array('title' => 'Admin', 'content' => gb_render('admin', array('entries' => $entries, 'msg' => $msg, 'user' => $_SESSION['admin']))));
