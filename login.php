<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/auth.php';

$email = '';
$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    require_post_csrf();
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Εισάγετε έγκυρο email και κωδικό πρόσβασης.';
    } else {
        $user = find_user_by_email($email);
        if ($user !== null && password_verify($password, (string) $user['password_hash'])) {
            login_user($user);
            flash('Καλώς ήρθατε, ' . (string) $user['username'] . '.');
            redirect('dashboard.php');
        }
        $error = 'Λάθος email ή κωδικός πρόσβασης.';
    }
}

$title = 'Σύνδεση';
require __DIR__ . '/inc/header.php';
?>
<section class="card form-card">
  <h1>Σύνδεση Χρήστη</h1>
  <?php if ($error !== ''): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
  <form method="post" action="login.php" id="login-form" novalidate>
    <?= csrf_field() ?>
    <div class="field">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" value="<?= e($email) ?>" required>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input id="password" name="password" type="password" required>
    </div>
    <button type="submit" class="btn">Σύνδεση</button>
  </form>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
