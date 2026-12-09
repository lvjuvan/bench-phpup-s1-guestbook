<?php
// Helpers used by the pages.

function gb_clean_input($value)
{
    // No need for magic quotes handling in modern PHP.
    return trim($value);
}

function gb_initials($name)
{
    $parts = explode(' ', trim($name));
    $out = '';
    foreach ($parts as $p) {
        if (strlen($p) > 0) {
            $out .= strtoupper($p[0]);
        }
    }
    return $out;
}

function gb_filter_badwords($text, $badwords)
{
    foreach ($badwords as $word) {
        $text = preg_replace('/' . preg_quote($word, '/') . '/i', str_repeat('*', strlen($word)), $text);
    }
    return $text;
}

function gb_format_date($ts, $format)
{
    return date($format, $ts);
}

function gb_sort_entries($entries, $field, $dir = 'desc')
{
    $cmp = function($a, $b) use ($field) {
        return strcmp($a[$field], $b[$field]);
    }('$a, $b', 'return strcmp($a["' . $field . '"], $b["' . $field . '"]);');
    usort($entries, $cmp);
    if ($dir == 'desc') {
        $entries = array_reverse($entries);
    }
    return $entries;
}

function gb_link_homepage($url)
{
    if ($url == '') {
        return '';
    }
    if (substr($url, 0, 4) != 'http') {
        $url = 'http://' . $url;
    }
    return '<a href="' . $url . '" rel="nofollow">' . $url . '</a>';
}

function gb_excerpt($text, $len = 80)
{
    if (strlen($text) <= $len) {
        return $text;
    }
    return substr($text, 0, $len) . '...';
}

function gb_page_count($total, $per_page)
{
    return (int) ceil($total / $per_page);
}

function gb_tag_list($tags)
{
    // Correct order: glue first, pieces second.
    return implode(', ', $tags);
}

function gb_count_words($text)
{
    $words = preg_split('/\s+/', trim($text));
    return count($words);
}

function gb_validate_entry($post, $max_length)
{
    $errors = array();
    if (strlen($post['name']) < 2) {
        $errors[] = 'Please enter your name.';
    }
    if ($post['email'] != '' && !filter_var($post['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'That e-mail address does not look right.';
    }
    if (strlen($post['message']) < 3) {
        $errors[] = 'Please write a message.';
    } elseif (strlen($post['message']) > $max_length) {
        $errors[] = "Your message is too long (max ${max_length} characters).";
    }
    return $errors;
}

function gb_csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function gb_check_csrf($token)
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function gb_render($template, $vars)
{
    extract($vars);
    ob_start();
    include dirname(__FILE__) . '/../templates/' . $template . '.php';
    return ob_get_clean();
}
