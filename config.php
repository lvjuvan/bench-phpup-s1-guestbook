<?php
// Site configuration
$CONFIG = array(
    'title'      => 'Our Guestbook',
    'db_file'    => dirname(__FILE__) . '/data/guestbook.sqlite',
    'per_page'   => 5,
    'max_length' => 500,
    'date_format'=> 'Y-m-d H:i',
    'badwords'   => array('spam', 'viagra', 'casino'),
    'admin_user' => 'admin',
    'admin_pass' => 'letmein',
);
if (getenv('GUESTBOOK_DB')) {
    $CONFIG['db_file'] = getenv('GUESTBOOK_DB');
}
