<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $role = trim($_POST['role']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        try {
            
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = "Email already registered.";
            } else {
                
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, role, password) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$name, $email, $phone, $role, $hashedPassword]);
                
                $success = "Registration successful! Redirecting to login...";
                echo "<script>
                    setTimeout(() => { window.location.href = 'login.php'; }, 2000);
                </script>";
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<main class="container page-content" style="max-width: 550px; margin-top: 100px;">
  <div class="card shadow p-4">
    <h3 class="text-center mb-4">Create Your SkillBase Account</h3>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="mb-3">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" id="name" name="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" id="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="phone" class="form-label">Phone Number (Optional)</label>
        <input type="text" id="phone" name="phone" class="form-control">
      </div>

      <div class="mb-3">
        <label for="role" class="form-label">Register As</label>
        <select id="role" name="role" class="form-select" required>
          <option value="" disabled selected>Select your role</option>
          <option value="it">IT Professional</option>
          <option value="client">Client</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="confirm_password" class="form-label">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-warning w-100">Register</button>

      <div class="text-center mt-3">
        <p>Already have an account? <a href="login.php" class="text-decoration-none text-primary">Login here</a></p>
      </div>
    </form>
  </div>
</main>

<?php require_once 'includes/footer.php'; ?>
