import pygments
from pygments.lexers import get_lexer_by_name
from pygments.formatters import ImageFormatter

code = """// 1. Calculate Durations
foreach ($tasks as $task) {
    $task->duration = max(1, $task->start_date->diffInDays($task->end_date));
    $task->es = 0; $task->ef = 0; $task->ls = 0; $task->lf = 0;
}

// 2. Forward Pass (Early Start / Early Finish)
$changed = true;
while ($changed) {
    $changed = false;
    foreach ($tasks as $task) {
        $maxEF = 0;
        foreach ($task->predecessors as $pred) {
            $predTask = $tasks->firstWhere('id', $pred->id);
            if ($predTask && $predTask->ef > $maxEF) {
                $maxEF = $predTask->ef;
            }
        }
        $newES = $maxEF;
        $newEF = $newES + $task->duration;
        if ($task->es !== $newES || $task->ef !== $newEF) {
            $task->es = $newES; $task->ef = $newEF;
            $changed = true;
        }
    }
}

// 3. Backward Pass (Late Start / Late Finish)
$maxProjectEF = $tasks->max('ef');
foreach ($tasks as $task) {
    $task->lf = $maxProjectEF;
    $task->ls = $task->lf - $task->duration;
}

$changed = true;
while ($changed) {
    $changed = false;
    foreach ($tasks as $task) {
        $minLS = $maxProjectEF;
        $hasSuccessor = false;
        foreach ($tasks as $potentialSuccessor) {
            if ($potentialSuccessor->predecessors->contains('id', $task->id)) {
                $hasSuccessor = true;
                if ($potentialSuccessor->ls < $minLS) {
                    $minLS = $potentialSuccessor->ls;
                }
            }
        }
        if ($hasSuccessor) {
            $newLF = $minLS;
            $newLS = $newLF - $task->duration;
            if ($task->ls !== $newLS || $task->lf !== $newLF) {
                $task->ls = $newLS; $task->lf = $newLF;
                $changed = true;
            }
        }
    }
}

// 4. Calculate Slack & Identify Critical Path
foreach ($tasks as $task) {
    $task->slack = (int) ($task->ls - $task->es);
    $task->is_critical = $task->slack <= 0;
}"""

lexer = get_lexer_by_name("php")
formatter = ImageFormatter(font_size=18, line_numbers=True, style='monokai')
out_path = r"c:\laragon\www\CPPTS\cppts-app\cpm_snippet.png"

with open(out_path, "wb") as f:
    f.write(pygments.highlight(code, lexer, formatter))

print(f"Generated {out_path}")
