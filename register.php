<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/auth.php';

$old = ['username' => '', 'email' => '', 'role' => 'member', 'reg_code' => ''];
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    require_post_csrf();
    $old['username'] = trim((string) ($_POST['username'] ?? ''));
    $old['email'] = trim((string) ($_POST['email'] ?? ''));
    $old['role'] = (string) ($_POST['role'] ?? 'member');
    $old['reg_code'] = trim((string) ($_POST['reg_code'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!preg_match('/^[\p{L}\p{N}_.\-]{3,30}$/u', $old['username'])) {
        $errors['username'] = '3–30 χαρακτήρες (γράμματα, αριθμοί, _, ., -).';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Εισάγετε έγκυρο email.';
    }
    if (mb_strlen($password) < 8) {
        $errors['password'] = 'Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.';
    }
    if (!in_array($old['role'], ['member', 'librarian'], true)) {
        $errors['role'] = 'Επιλέξτε έγκυρο ρόλο.';
    }
    $roleInfo = role_info_for_code($old['reg_code']);
    if ($roleInfo === null || $roleInfo['name'] !== $old['role']) {
        $errors['reg_code'] = 'Μη έγκυρος ειδικός κωδικός εγγραφής για τον επιλεγμένο ρόλο.';
    }

    if (!$errors) {
        try {
            $st = db()->prepare('INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)');
            $st->execute([$old['username'], $old['email'], password_hash($password, PASSWORD_DEFAULT), $roleInfo['id']]);
            flash('Η εγγραφή ολοκληρώθηκε. Μπορείτε να συνδεθείτε.');
            redirect('login.php');
        } catch (PDOException $ex) {
            if (($ex->errorInfo[1] ?? null) === 1062) {
                $errors['email'] = 'Το username ή το email χρησιμοποιείται ήδη.';
            } else {
                throw $ex;
            }
        }
    }
}

$title = 'Εγγραφή';
require __DIR__ . '/inc/header.php';
?>
<section class="card form-card">
  <h1>Εγγραφή Χρήστη</h1>
  <form method="post" action="register.php" id="register-form" novalidate>
    <?= csrf_field() ?>
    <div class="field">
      <label for="username">Username</label>
      <input id="username" name="username" type="text" value="<?= e($old['username']) ?>" required>
      <?php if (isset($errors['username'])): ?><span class="error"><?= e($errors['username']) ?></span><?php endif; ?>
    </div>
    <div class="field">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" value="<?= e($old['email']) ?>" required>
      <?php if (isset($errors['email'])): ?><span class="error"><?= e($errors['email']) ?></span><?php endif; ?>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input id="password" name="password" type="password" required>
      <?php if (isset($errors['password'])): ?><span class="error"><?= e($errors['password']) ?></span><?php endif; ?>
    </div>
    <div class="field">
      <label for="role">Ρόλος</label>
      <select id="role" name="role">
        <option value="member" <?= $old['role'] === 'member' ? 'selected' : '' ?>>Μέλος</option>
        <option value="librarian" <?= $old['role'] === 'librarian' ? 'selected' : '' ?>>Βιβλιοθηκονόμος</option>
      </select>
    </div>
    <div class="field">
      <label for="reg_code">Ειδικός κωδικός εγγραφής</label>
      <input id="reg_code" name="reg_code" type="text" value="<?= e($old['reg_code']) ?>" required>
      <?php if (isset($errors['reg_code'])): ?><span class="error"><?= e($errors['reg_code']) ?></span><?php endif; ?>
    </div>
    <button type="submit" class="btn">Εγγραφή</button>
  </form>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
