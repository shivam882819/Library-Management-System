<?php
// Loads library_db.sql into an empty database. Runs before each deploy and
// does nothing once the users table exists.

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../config/db.php';

$found = $mysqli->query("SHOW TABLES LIKE 'users'");
if ($found === false) {
    fwrite(STDERR, "Import check failed: {$mysqli->error}\n");
    exit(1);
}
if ($found->num_rows > 0) {
    echo "Database already set up, skipping import.\n";
    exit;
}

$sql = file_get_contents(__DIR__ . '/../library_db.sql');
if ($sql === false) {
    fwrite(STDERR, "Could not read library_db.sql\n");
    exit(1);
}

if ($mysqli->multi_query($sql)) {
    do {
        if ($result = $mysqli->store_result()) {
            $result->free();
        }
    } while ($mysqli->more_results() && $mysqli->next_result());
}

if ($mysqli->errno) {
    fwrite(STDERR, "Import failed: {$mysqli->error}\n");
    exit(1);
}

echo "Imported library_db.sql into {$database} on {$host}.\n";
