<?php
try {
    $db = new SQLite3('database/database.sqlite');
    $tables = $db->query("SELECT name FROM sqlite_master WHERE type='table'");
    echo "Tables in SQLite:\n";
    while ($row = $tables->fetchArray(SQLITE3_ASSOC)) {
        echo "- " . $row['name'] . "\n";
        $count = $db->querySingle("SELECT count(*) FROM " . $row['name']);
        echo "  Count: " . $count . "\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
