<?php 
require_once __DIR__ . '/functions.php';
?>
<!doctype html>
<html lang="en">
<head>
  <head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>SkillBase</title>

  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">


  <link rel="stylesheet" href="/skillbase_project/css/style.css">
</head>

  <style>
    .navbar {
      background-color: #1c1f23;
      padding: 0.6rem 1rem;
    }
    .navbar-brand img {
      height: 35px;
      margin-right: 8px;
    }
    .navbar-brand {
      font-weight: 600;
      color: #ffc107 !important;
      font-size: 1.2rem;
    }
    body {
      margin: 0;
      overflow-x: hidden;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="/skillbase_project/index.php">
      <img src="/skillbase_project/images/logo.jpg" alt="SkillBase">
      SkillBase
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/skillbase_project/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/skillbase_project/about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="/skillbase_project/dashboard/jobs.php">Jobs</a></li>
        <li class="nav-item"><a class="nav-link" href="/skillbase_project/contact.php">Contact</a></li>

        <?php if(!isLoggedIn()): ?>
          <li class="nav-item"><a class="nav-link" href="/skillbase_project/login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-warning ms-2" href="/skillbase_project/register.php">Register</a></li>
        <?php else: 
          $user = currentUser();
        ?>
          <li class="nav-item"><a class="nav-link" href="/skillbase_project/dashboard/index.php">Dashboard</a></li>
          <li class="nav-item">
            <form method="POST" action="/skillbase_project/logout.php" class="d-inline">
              <button class="btn btn-danger ms-2">Logout</button>
            </form>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
