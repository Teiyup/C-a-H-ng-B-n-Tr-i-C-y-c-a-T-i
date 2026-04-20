<?php
require_once __DIR__ . '/db/db.php';
$db = new Database();
$conn = $db->connect();
$schema = $db->queryOne('SELECT DATABASE() AS dbname');
$dbname = $schema['dbname'] ?? 'buonban';

try {
    $cols = $db->queryAll(
        'SELECT COLUMN_NAME, DATA_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?',
        [$dbname, 'cart_items']
    );
    if (!$cols) {
        echo "Table 'cart_items' does not exist in database '$dbname'.\n";
    } else {
        echo "Columns in $dbname.cart_items:\n";
        foreach ($cols as $c) {
            echo "- " . $c['COLUMN_NAME'] . " (" . $c['DATA_TYPE'] . ")\n";
        }
    }
} catch (Exception $e) {
    echo "Error checking schema: " . $e->getMessage();
}

// Also show sample rows (if any)
try {
    $rows = $db->queryAll('SELECT * FROM cart_items LIMIT 5');
    if ($rows) {
        echo "\nSample rows (up to 5):\n";
        foreach ($rows as $r) {
            echo json_encode($r) . "\n";
        }
    } else {
        echo "\nNo rows in cart_items table.\n";
    }
} catch (Exception $e) {
    echo "\nCannot query cart_items: " . $e->getMessage();
}

echo "\n\nIf 'session_id' is missing, run setup_cart.php or create the table using the SQL in db/migrations/001_create_cart_items_table.sql\n";
?>