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
    $p = $_POST['password'];
    $stmt = db()->prepare("SELECT * FROM users WHERE username = :u");
    $stmt->execute([':u' => $u]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $valid = false;
    foreach ($rows as $row) {
        if (password_verify($p, $row['password'])) {
            $valid = true;
            $user = $row;
            break;
        }
    }
    if ($valid) {
        $_SESSION['admin'] = $user['username'];
        db_exec("UPDATE users SET last_login = " . gb_now() . " WHERE id = " . $user['id']);
        $msg = 'Welcome back, ' . $user['username'] . '!';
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

if ($action == 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    if (gb_check_csrf($_POST['csrf'])) {
        entries_delete($_POST['id']);
        $msg = 'Entry ' . $_POST['id'] . ' deleted.';
    } else {
        $msg = 'Invalid CSRF token.';
    }
} elseif ($action == 'hide' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    if (gb_check_csrf($_POST['csrf'])) {
        db_exec("UPDATE entries SET approved = 0 WHERE id = " . $_POST['id']);
        $msg = 'Entry ' . $_POST['id'] . ' hidden.';
    } else {
        $msg = 'Invalid CSRF token.';
    }
}

$entries = db_query("SELECT * FROM entries ORDER BY created DESC, id DESC");
echo gb_render('layout', array('title' => 'Admin', 'content' => gb_render('admin', array('entries' => $entries, 'msg' => $msg, 'user' => $_SESSION['admin']))));
