<!DOCTYPE html>
<html lang="en">
  <?php require_once 'includes/header.php'; ?>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About SkillBase</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <style>
   .hero-section {
      background: url('images/ab.jpg') no-repeat center center/cover;
      height: 100vh;            
    margin-top: -100px;        
    padding-top: 80px;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }
    .team-card img {
      transition: transform 0.3s ease;
    }
    .team-card:hover img {
      transform: scale(1.1);
    }

  </style>
</head>

<body>
  <div class="page-content">
    
    <header class="hero-section">
      <div class="container">
        <h1 class="display-4 fw-bold">About SkillBase</h1>
        <p class="lead">Empowering unemployed IT profs with opportunities in the digital economy.<br> Learn, connect, grow your career, and achieve your goals.</p>
      </div>
    </header>

    
    <section class="container-fluid py-5" style="background-color:#eaf6ff;">
      <div class="container text-center">
        <div class="row">
          <div class="col-md-4">
            <h4>Our Mission</h4>
            <p>To empower unemployed IT graduates by providing a platform to showcase skills, connect with clients, and secure valuable opportunities.</p>
          </div>
          <div class="col-md-4">
            <h4>Our Vision</h4>
            <p>To be the leading online platform in Africa that bridges the gap between tech talent and digital opportunities.</p>
          </div>
          <div class="col-md-4">
            <h4>Our Values</h4>
            <p>Integrity • Innovation • Collaboration • Excellence</p>
          </div>
        </div>
      </div>
    </section>

    
    <section class="py-5">
      <div class="container text-center">
        <h3>How It Works</h3>
        <div class="row mt-4">
          <div class="col-md-4">
            <i class="fas fa-user-plus fa-2x text-warning"></i>
            <h5>1. Register</h5>
            <p>Create an account and join the SkillBase community.</p>
          </div>
          <div class="col-md-4">
            <i class="fas fa-id-card fa-2x text-warning"></i>
            <h5>2. Create Profile</h5>
            <p>Showcase your skills, portfolio, and experience.</p>
          </div>
          <div class="col-md-4">
            <i class="fas fa-briefcase fa-2x text-warning"></i>
            <h5>3. Apply or Hire</h5>
            <p>Find opportunities or hire IT professionals instantly.</p>
          </div>
        </div>
      </div>
    </section>

    
    <section class="container py-5">
      <h3 class="text-center mb-4">Meet Our Team</h3>
      <div class="row text-center">
        <div class="col-md-4 team-card">
          <img src="images/hero.jpg" class="rounded-circle mb-2" width="120" height="120" alt="Team Member">
          <h5>Cynthia.A</h5>
          <p>Founder & CEO</p>
        </div>
        <div class="col-md-4 team-card">
          <img src="images/cyn.jpeg" class="rounded-circle mb-2" width="120" height="120" alt="Team Member">
          <h5>Atieno.C</h5>
          <p>Lead Developer</p>
        </div>
        <div class="col-md-4 team-card">
          <img src="images/ste.jpeg" class="rounded-circle mb-2" width="120" height="120" alt="Team Member">
          <h5>Stecy.A</h5>
          <p>Marketer</p>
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
