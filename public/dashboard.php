<?php require '../config.php';
$u = user();
$exams = q('SELECT e.*, a.id attempt_id, a.score, a.total, a.submitted_at FROM exams e
    LEFT JOIN attempts a ON a.exam_id=e.id AND a.user_id=? WHERE e.is_published=1 ORDER BY e.id DESC', [$u['id']])->fetchAll();
page('Hello, '.$u['name']);
if ($u['role'] === 'admin') echo '<p><a href="admin.php">Manage exams</a></p>';
if (!$exams) echo '<p>No exams are open yet.</p>';
foreach ($exams as $x): ?>
<div class="row"><div><strong><?= e($x['title']) ?></strong><br><?= (int)$x['duration_min'] ?> minutes</div>
<?php if ($x['submitted_at']): ?><a href="result.php?id=<?= $x['attempt_id'] ?>">Result: <?= $x['score'] ?>/<?= $x['total'] ?></a>
<?php else: ?><a class="btn" href="exam.php?id=<?= $x['id'] ?>"><?= $x['attempt_id'] ? 'Resume' : 'Start' ?></a><?php endif ?></div>
<?php endforeach; foot();
