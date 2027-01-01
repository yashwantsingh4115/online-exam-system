<?php require '../config.php';
$u = user();
$exam = q('SELECT * FROM exams WHERE id=? AND is_published=1', [(int)($_GET['id'] ?? 0)])->fetch();
if (!$exam) go('dashboard.php');
q('INSERT IGNORE INTO attempts(user_id,exam_id,started_at) VALUES(?,?,NOW())', [$u['id'], $exam['id']]);
$a = q('SELECT *, TIMESTAMPDIFF(SECOND,started_at,NOW()) elapsed FROM attempts WHERE user_id=? AND exam_id=?', [$u['id'], $exam['id']])->fetch();
if ($a['submitted_at']) go('result.php?id='.$a['id']);
$qs = q('SELECT * FROM questions WHERE exam_id=? ORDER BY id', [$exam['id']])->fetchAll();
$left = $exam['duration_min'] * 60 - $a['elapsed'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' || $left <= -30) { // 30s grace for slow networks
    $db->beginTransaction();
    $lock = q('UPDATE attempts SET submitted_at=NOW(), total=? WHERE id=? AND submitted_at IS NULL', [count($qs), $a['id']]);
    if ($lock->rowCount()) {
        $score = 0;
        foreach ($qs as $row) {
            $pick = $left > -30 ? ($_POST['ans'][$row['id']] ?? null) : null;
            if (!in_array($pick, ['a','b','c','d'], true)) $pick = null;
            q('INSERT INTO answers(attempt_id,question_id,chosen) VALUES(?,?,?)', [$a['id'], $row['id'], $pick]);
            if ($pick === $row['correct']) $score++;
        }
        q('UPDATE attempts SET score=? WHERE id=?', [$score, $a['id']]);
    }
    $db->commit();
    go('result.php?id='.$a['id']);
}
page($exam['title']); ?>
<div id="timer" data-left="<?= max(0, $left) ?>" aria-live="off"></div>
<form method="post" id="exam"><?= csrf() ?>
<?php foreach ($qs as $n => $row): ?>
<fieldset><legend><?= $n+1 ?>. <?= e($row['question']) ?></legend>
<?php foreach (['a','b','c','d'] as $o): ?>
<label class="opt"><input type="radio" name="ans[<?= $row['id'] ?>]" value="<?= $o ?>"> <?= e($row["opt_$o"]) ?></label>
<?php endforeach ?></fieldset>
<?php endforeach ?>
<button>Submit exam</button></form>
<?php foot();
