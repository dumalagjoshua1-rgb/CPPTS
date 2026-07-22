<?php
try {
    $db = new PDO('mysql:host=127.0.0.1;dbname=cppts_app', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $projects = $db->query("SELECT * FROM projects LIMIT 2")->fetchAll(PDO::FETCH_ASSOC);
    $phases = $db->query("SELECT * FROM project_phases LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    $tasks = $db->query("SELECT * FROM project_tasks LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);

    echo "=== Projects ===\n";
    print_r($projects);
    echo "\n=== Phases ===\n";
    print_r($phases);
    echo "\n=== Tasks ===\n";
    print_r($tasks);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
