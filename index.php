<?php 
require_once 'includes/header.php'; 
?>


<header class="hero-section d-flex align-items-center text-white text-center" 
        style="background: url('images/heresec.jpg') no-repeat center center/cover; height: 90vh;">
  <div class="container-fluid">
    <h1 class="display-4 fw-bold">Connecting IT Professionals with Opportunities</h1>
    <p class="lead">Showcase your skills and find work</p>

    <div class="mt-4">
      <a href="register.php" class="btn btn-warning btn-lg me-2">Join SkillBase</a>
      <a href="jobs.php" class="btn btn-outline-light btn-lg">Browse Jobs</a>
    </div>

    
    <div class="search-box mt-5 p-3 bg-dark bg-opacity-75 rounded">
      <form class="d-flex justify-content-center">
        <input type="text" class="form-control w-50 me-2" placeholder="Search by role, skills, or keywords">
        <button class="btn btn-warning"><i class="fas fa-search"></i> Search</button>
      </form>
    </div>
  </div>
</header>


<section class="container-fluid py-5" style="background-color:#eaf6ff;">
  <div class="container text-center">
    <h2 class="mb-4">Skills</h2>
    <div class="row">
      <div class="col-md-4 service-card">
        <img src="images/web.jpg" alt="Web Development" class="service-img mb-3" style="width:100%; height:200px; object-fit:cover;">
        <h4>Web Development</h4>
        <p>Build responsive websites and applications tailored to client needs.</p>
      </div>
      <div class="col-md-4 service-card">
        <img src="images/network.jpg" alt="Networking" class="service-img mb-3" style="width:100%; height:200px; object-fit:cover;">
        <h4>Networking</h4>
        <p>Infrastructure setup, troubleshooting, and IT support.</p>
      </div>
      <div class="col-md-4 service-card">
        <img src="images/datascience.jpg" alt="Data Science" class="service-img mb-3" style="width:100%; height:200px; object-fit:cover;">
        <h4>Data Science</h4>
        <p>Analytics and Machine Learning solutions for businesses.</p>
      </div>
    </div>
  </div>
</section>


<section class="container-fluid py-5" style="background-color:#eaf6ff;">
  <div class="container">
    <h3 class="text-center mb-4">Featured Jobs</h3>
    <div class="row">
      <div class="col-md-4 mb-3">
        <div class="card p-3">
          <h5>Web Developer</h5>
          <p>Eldoret • Full-time</p>
          <a href="jobs.php" class="btn btn-dark btn-sm">Apply</a>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="card p-3">
          <h5>Network Engineer</h5>
          <p>Nairobi • Contract</p>
          <a href="jobs.php" class="btn btn-dark btn-sm">Apply</a>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="card p-3">
          <h5>Graphic Designer</h5>
          <p>Ruiru • Full-time</p>
          <a href="jobs.php" class="btn btn-dark btn-sm">Apply</a>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="container-fluid py-5" style="background-color:#eaf6ff;">
  <div class="container">
    <h3 class="text-center mb-4">What Our Users Say</h3>
    <div class="row text-center">
      <div class="col-md-4">
        <blockquote>"SkillBase helped me land my first well paying job!"</blockquote>
        <p> Milly, Graphic Designer</p>
      </div>
      <div class="col-md-4">
        <blockquote>"A great platform for IT graduates."</blockquote>
        <p> Vivian, Web developer</p>
      </div>
      <div class="col-md-4">
        <blockquote>"I found reliable clients here."</blockquote>
        <p>David, Network Engineer</p>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
