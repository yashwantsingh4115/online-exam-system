<?php require '../config.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = (string)($_POST['password'] ?? '');
    if (isset($_POST['register'])) {
        $name = trim($_POST['name'] ?? '');
        if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
            $err = 'Enter your name, a valid email and a password of 8+ characters.';
        } else try {
            q('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)', [$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
        } catch (PDOException $x) {
            if ($x->getCode() !== '23000') throw $x;
            $err = 'This email is already registered. Log in instead.';
        }
    }
    if (!$err) {
        $u = q('SELECT id,password_hash FROM users WHERE email=?', [$email])->fetch();
        if ($u && password_verify($pass, $u['password_hash'])) {
            session_regenerate_id(true); $_SESSION['uid'] = $u['id']; go('dashboard.php');
        }
        $err = 'Email or password is incorrect.';
    }
}
page('Log in or register');
if ($err) echo '<p class="error">'.e($err).'</p>'; ?>
<form method="post" class="box"><h2>Log in</h2><?= csrf() ?>
<label>Email <input type="email" name="email" required></label>
<label>Password <input type="password" name="password" required></label>
<button>Log in</button></form>
<form method="post" class="box"><h2>New student</h2><?= csrf() ?>
<label>Name <input name="name" maxlength="100" required></label>
<label>Email <input type="email" name="email" required></label>
<label>Password <input type="password" name="password" minlength="8" required></label>
<button name="register">Register</button></form>
<?php foot();
