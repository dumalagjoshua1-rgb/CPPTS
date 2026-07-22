<?php
try {
    $db = new PDO('mysql:host=127.0.0.1;dbname=cppts_app', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $projects = $db->query("SELECT id, name, budget, start_date, end_date, progress FROM projects")->fetchAll(PDO::FETCH_ASSOC);
    $phases = $db->query("SELECT id, project_id, name, progress FROM phases")->fetchAll(PDO::FETCH_ASSOC);
    $tasks = $db->query("SELECT id, project_id, title, status, due_date, amount, cumulative_accomplished_qty, progress FROM tasks LIMIT 15")->fetchAll(PDO::FETCH_ASSOC);

    $data = [
        'projects' => $projects,
        'phases' => $phases,
        'tasks' => $tasks
    ];
    file_put_contents('thesis_data.json', json_encode($data, JSON_PRETTY_PRINT));
    echo "Saved to thesis_data.json\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
