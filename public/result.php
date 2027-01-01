<?php require '../config.php';
$u = user();
$a = q('SELECT a.*, e.title FROM attempts a JOIN exams e ON e.id=a.exam_id
    WHERE a.id=? AND a.user_id=? AND a.submitted_at IS NOT NULL', [(int)($_GET['id'] ?? 0), $u['id']])->fetch();
if (!$a) go('dashboard.php');
page($a['title'].' result');
echo '<p class="score">'.(int)$a['score'].' / '.(int)$a['total'].'</p>';
$rows = q('SELECT q.*, an.chosen FROM answers an JOIN questions q ON q.id=an.question_id WHERE an.attempt_id=? ORDER BY q.id', [$a['id']]);
foreach ($rows as $r) {
    $ok = $r['chosen'] === $r['correct'];
    echo '<div class="row"><div><strong>'.e($r['question']).'</strong><br>Your answer: '
        .e($r['chosen'] ? $r['opt_'.$r['chosen']] : 'Not answered')
        .'</div><span class="'.($ok ? 'good' : 'error').'">'.($ok ? 'Correct' : 'Wrong').'</span></div>';
}
echo '<p><a href="dashboard.php">Back to exams</a></p>';
foot();
