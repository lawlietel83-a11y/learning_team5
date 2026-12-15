<?php

$sqliteSource = __DIR__ . '/../database/database.sqlite';
$sqliteDest = '/tmp/database.sqlite';

if (file_exists($sqliteSource) && !file_exists($sqliteDest)) {
    copy($sqliteSource, $sqliteDest);
}

require __DIR__ . '/../public/index.php';
