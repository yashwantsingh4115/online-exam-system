<?php require '../config.php';
user('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['exam_id'] ?? 0);
    $f = fn($k) => trim($_POST[$k] ?? '');
    $draft = q('SELECT id FROM exams WHERE id=? AND is_published=0', [$id])->fetch();
    if (isset($_POST['new_exam']) && $f('title')) {
        q('INSERT INTO exams(title,duration_min) VALUES(?,?)', [$f('title'), max(1, (int)$f('duration'))]);
    } elseif (isset($_POST['add_q']) && $draft && $f('question') && in_array($f('correct'), ['a','b','c','d'], true)) {
        q('INSERT INTO questions(exam_id,question,opt_a,opt_b,opt_c,opt_d,correct) VALUES(?,?,?,?,?,?,?)',
          [$id, $f('question'), $f('a'), $f('b'), $f('c'), $f('d'), $f('correct')]);
    } elseif (isset($_POST['publish']) && $draft) {
        q('UPDATE exams SET is_published=1 WHERE id=? AND EXISTS(SELECT 1 FROM questions WHERE exam_id=?)', [$id, $id]);
    }
    go('admin.php');
}
page('Manage exams'); ?>
<form method="post" class="box"><h2>New exam</h2><?= csrf() ?>
<label>Title <input name="title" maxlength="150" required></label>
<label>Minutes <input type="number" name="duration" min="1" value="15" required></label>
<button name="new_exam">Create exam</button></form>
<?php foreach (q('SELECT e.*, (SELECT COUNT(*) FROM questions WHERE exam_id=e.id) n FROM exams e ORDER BY id DESC') as $x): ?>
<section class="box"><h2><?= e($x['title']) ?> (<?= $x['n'] ?> questions)</h2>
<?php if ($x['is_published']): echo '<p>Published</p>'; else: ?>
<form method="post"><?= csrf() ?><input type="hidden" name="exam_id" value="<?= $x['id'] ?>">
<label>Question <input name="question" required></label>
<?php foreach (['a','b','c','d'] as $o) echo "<label>Option $o <input name=\"$o\" maxlength=\"255\" required></label>"; ?>
<label>Correct option <select name="correct"><option>a</option><option>b</option><option>c</option><option>d</option></select></label>
<button name="add_q">Add question</button>
<button name="publish" formnovalidate>Publish exam</button></form>
<?php endif ?></section>
<?php endforeach; foot();
