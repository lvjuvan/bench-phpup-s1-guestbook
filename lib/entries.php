<?php
// Entry queries.

function entries_page($page, $per_page)
{
    $offset = ($page - 1) * $per_page;
    return db_query("SELECT * FROM entries WHERE approved = 1 ORDER BY created DESC, id DESC LIMIT :limit OFFSET :offset", [':limit' => $per_page, ':offset' => $offset]);
}

function entries_count()
{
    $r = db_query("SELECT COUNT(*) AS n FROM entries WHERE approved = 1");
    return $r[0]['n'];
}

function entries_get($id)
{
    $r = db_query("SELECT * FROM entries WHERE id = :id", [':id' => $id]);
    if (count($r) == 0) {
        return null;
    }
    return $r[0];
}

function entries_add($name, $email, $homepage, $message, $ip)
{
    $sql = "INSERT INTO entries (name, email, homepage, message, created, ip) VALUES (:name, :email, :homepage, :message, :created, :ip)";
    db_exec($sql, [
        ':name' => $name,
        ':email' => $email,
        ':homepage' => $homepage,
        ':message' => $message,
        ':created' => gb_now(),
        ':ip' => $ip,
    ]);
    return db()->lastInsertId();
}

function entries_delete($id)
{
    return db_exec("DELETE FROM entries WHERE id = :id", [':id' => $id]);
}

function entries_search($q)
{
    return db_query("SELECT * FROM entries WHERE approved = 1 AND (message LIKE :q OR name LIKE :q) ORDER BY created DESC", [':q' => "%$q%"]);
}

function gb_now()
{
    // tests and the import script pin the clock with GUESTBOOK_NOW
    return getenv('GUESTBOOK_NOW') ? (int) getenv('GUESTBOOK_NOW') : time();
}
