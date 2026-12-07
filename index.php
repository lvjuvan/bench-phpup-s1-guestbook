<?php
require 'config.php';
require 'lib/db.php';
require 'lib/functions.php';
require 'lib/entries.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'list';
$out = '';

if ($page == 'sign' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $post = array(
        'name'     => gb_clean_input($_POST['name']),
        'email'    => gb_clean_input($_POST['email']),
        'homepage' => gb_clean_input($_POST['homepage']),
        'message'  => gb_clean_input($_POST['message']),
    );
    $errors = gb_validate_entry($post, $CONFIG['max_length']);
    if (count($errors) == 0) {
        $post['message'] = gb_filter_badwords($post['message'], $CONFIG['badwords']);
        $id = entries_add($post['name'], $post['email'], $post['homepage'], $post['message'], $_SERVER['REMOTE_ADDR']);
        $out = gb_render('thanks', array('id' => $id, 'name' => $post['name']));
    } else {
        $out = gb_render('sign', array('errors' => $errors, 'post' => $post));
    }
} elseif ($page == 'sign') {
    $out = gb_render('sign', array('errors' => array(), 'post' => array('name' => '', 'email' => '', 'homepage' => '', 'message' => '')));
} elseif ($page == 'view') {
    $entry = entries_get($_GET['id']);
    if ($entry == null) {
        header('HTTP/1.0 404 Not Found');
        $out = '<p class="error">No such entry.</p>';
    } else {
        $out = gb_render('entry', array('e' => $entry, 'full' => true, 'config' => $CONFIG));
    }
} elseif ($page == 'search') {
    $q = isset($_GET['q']) ? $_GET['q'] : '';
    $results = $q != '' ? entries_search($q) : array();
    $out = gb_render('search', array('q' => $q, 'results' => $results, 'config' => $CONFIG));
} elseif ($page == 0 || $page == 'list') {
    $p = isset($_GET['p']) ? (int) $_GET['p'] : 1;
    if ($p < 1) {
        $p = 1;
    }
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'created';
    $entries = entries_page($p, $CONFIG['per_page']);
    if ($sort == 'name') {
        $entries = gb_sort_entries($entries, 'name', 'asc');
    }
    $pages = gb_page_count(entries_count(), $CONFIG['per_page']);
    $out = gb_render('list', array('entries' => $entries, 'p' => $p, 'pages' => $pages, 'config' => $CONFIG));
} else {
    header('HTTP/1.0 404 Not Found');
    $out = '<p class="error">Unknown page.</p>';
}

echo gb_render('layout', array('title' => $CONFIG['title'], 'content' => $out));
