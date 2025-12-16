<!DOCTYPE html>
<html lang="en">
  <?php require_once 'includes/header.php'; ?>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - SkillBase</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <style>
    .contact-section {
      background-color: #eaf6ff;
      padding: 60px 0;
      min-height: 80vh;
    }
    .contact-form {
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.1);
    }
    .contact-info i {
      font-size: 1.5rem;
      color: #ffc107;
      margin-right: 10px;
    }
    .form-control:focus {
      border-color: #ffc107;
      box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
    }
  </style>
</head>

<body>
  <div class="page-content">
    
    <section class="contact-section">
      <div class="container">
        <div class="text-center mb-4">
          <h2>Contact Us</h2>
          <p class="lead">We’d love to hear from you. Fill out the form below and our team will get back to you shortly.</p>
        </div>

        <div class="row justify-content-center">
          <div class="col-md-8">
            <div class="contact-form">
              <?php
              if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                  require_once 'includes/db_connect.php';
                  $name = trim($_POST['name']);
                  $email = trim($_POST['email']);
                  $message = trim($_POST['message']);

                  if ($name && $email && $message) {
                      $stmt = $pdo->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
                      if ($stmt->execute([$name, $email, $message])) {
                          echo '<div class="alert alert-success text-center">Your message has been sent successfully!</div>';
                      } else {
                          echo '<div class="alert alert-danger text-center">There was an error sending your message. Please try again.</div>';
                      }
                  } else {
                      echo '<div class="alert alert-warning text-center">Please fill in all fields.</div>';
                  }
              }
              ?>

              <form method="POST" action="">
                <div class="mb-3">
                  <label class="form-label">Name</label>
                  <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Email</label>
                  <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Message</label>
                  <textarea name="message" class="form-control" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-warning w-100">Send Message</button>
              </form>
            </div>
          </div>
        </div>

        <div class="row text-center mt-5 contact-info">
          <div class="col-md-4">
            <i class="fas fa-map-marker-alt"></i>
            <p>Ruiru, Kenya</p>
          </div>
          <div class="col-md-4">
            <i class="fas fa-envelope"></i>
            <p>support@skillbase.com</p>
          </div>
          <div class="col-md-4">
            <i class="fas fa-phone"></i>
            <p>+254726247968 </p>
          </div>
        </div>
      </div>
    </section>
  </div>

  
  <footer class="text-center">
    <p>© 2025 SkillBase</p>
    <a href="#"><i class="fab fa-facebook fa-lg"></i></a>
    <a href="#"><i class="fab fa-twitter fa-lg"></i></a>
    <a href="#"><i class="fab fa-linkedin fa-lg"></i></a>
    <a href="#"><i class="fab fa-github fa-lg"></i></a>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
