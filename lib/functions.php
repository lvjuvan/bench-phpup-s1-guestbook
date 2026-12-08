<?php
// Helpers used by the pages.

function gb_clean_input($value)
{
    if (get_magic_quotes_gpc()) {
        $value = stripslashes($value);
    }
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

function gb_escape_html($s)
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function gb_filter_badwords($text, $badwords)
{
    reset($badwords);
    while (list(, $word) = each($badwords)) {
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
    $cmp = create_function('$a, $b', 'return strcmp($a["' . $field . '"], $b["' . $field . '"]);');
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
    $escaped = gb_escape_html($url);
    return '<a href="' . $escaped . '" rel="nofollow">' . $escaped . '</a>';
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
    return implode($tags, ', ');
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

function gb_render($template, $vars)
{
    extract($vars);
    ob_start();
    include dirname(__FILE__) . '/../templates/' . $template . '.php';
    return ob_get_clean();
}
