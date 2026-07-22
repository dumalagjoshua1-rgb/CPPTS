<?php
try {
    $db = new PDO('mysql:host=127.0.0.1;dbname=cppts_app', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    $data = [];
    foreach ($tables as $table) {
        $cols = $db->query("DESCRIBE `$table`")->fetchAll(PDO::FETCH_COLUMN);
        $data[$table] = $cols;
    }
    file_put_contents('db_schema.json', json_encode($data, JSON_PRETTY_PRINT));
    echo "Saved to db_schema.json\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
