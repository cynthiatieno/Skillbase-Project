<?php require_once 'includes/header.php'; ?>

<main class="container page-content" style="max-width: 450px; margin-top: 100px;">
  <div class="card shadow p-4">
    <h3 class="text-center mb-4">Forgot Password</h3>
    <p class="text-center text-muted">Enter your registered email and we’ll send you password reset instructions.</p>

    <form method="POST" action="">
      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
      </div>
      <button type="submit" class="btn btn-warning w-100">Send Reset Link</button>
    </form>

    <div class="text-center mt-3">
      <a href="login.php" class="text-decoration-none text-primary">Back to Login</a>
    </div>
  </div>
</main>

<?php require_once 'includes/footer.php'; ?>
