<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;

        if ($user['role'] === 'client') {
            header("Location: dashboard/client.php");
            exit;
        } elseif ($user['role'] === 'it') {
            header("Location: dashboard/it.php");
            exit;
        } elseif ($user['role'] === 'admin') {
            header("Location: dashboard/admin.php");
            exit;
        }
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<main class="container page-content" style="max-width: 450px; margin-top: 100px;">
  <div class="card shadow p-4">
    <h3 class="text-center mb-4">Login to SkillBase</h3>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" id="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" required>
      </div>

      
      <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="showPassword">
        <label class="form-check-label" for="showPassword">Show Password</label>
      </div>

      <button type="submit" class="btn btn-warning w-100">Login</button>

      <div class="text-center mt-3">
        <a href="forgot_password.php" class="text-decoration-none text-primary">Forgot Password?</a>
      </div>

      <div class="text-center mt-3">
        <p>Don't have an account? <a href="register.php" class="text-decoration-none text-warning">Register here</a></p>
      </div>
    </form>
  </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const showPasswordCheckbox = document.getElementById('showPassword');
  const passwordInput = document.getElementById('password');
  
  showPasswordCheckbox.addEventListener('click', function() {
    if (showPasswordCheckbox.checked) {
      passwordInput.type = 'text';
    } else {
      passwordInput.type = 'password';
    }
  });
});
</script>

<?php require_once 'includes/footer.php'; ?>