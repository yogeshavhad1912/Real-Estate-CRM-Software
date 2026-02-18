<?php
?>

<div class="container-fluid">
  <div class="row min-vh-100">

    <!-- Sidebar -->
    <nav class="col-md-3 col-lg-2 d-md-block bg-primary text-white p-4">
<!-- <img src="assets/css/design.png" alt="Design Image" width="180" height="100"> -->
<h5 class="text-center">CRM SOFTWARE </h5>
      <hr class="text-light">

      <ul class="nav flex-column">
        <li class="nav-item">
          <a class="nav-link text-white" href="index.php?page=dasboards">
            <i class="fa fa-home"></i> Dashboard
          </a>
        </li>
        <li class="nav-item">
         <a href="index.php?page=customers&action=add" class="nav-link text-white">
     <i class="fa-solid fa-user"></i> Customers
    </a>
            
    
        <li class="nav-item">
          <a href="index.php?page=projects&action=add" class="nav-link text-white" >
            <i class="fa fa-building"></i> Projects
          </a>
        </li>
        <li class="nav-item">
  <a href="index.php?page=logout" class="nav-link text-white">
    <i class="fa fa-sign-out-alt"></i> Logout
  </a>
</li>

      </ul>
    </nav>

    <!-- Main Content -->
    <main class="col-md-9 col-lg-10 p-0">

      <!-- Top Navbar -->
   <!-- Top Navbar -->
<div class="d-flex align-items-center justify-content-between bg-primary text-white p-4">
  
  <!-- Title & Subtitle stacked vertically -->
  <div class="d-flex flex-column">
    <h3 class="mb-0">SHUBHANGI REALTORS.</h3>
    <h6 class="mb-0">Smart Property Management CRM</h6>
  </div>

  <!-- User info on the right -->
<div class="d-flex align-items-center">
  <div class="d-flex flex-column">
    <i class="fa-solid fa-user fs-5 me-2"></i>
    <span class="ml-1">
      <?= isset($_SESSION['user']['email']) 
            ? explode('@', $_SESSION['user']['email'])[0] 
            : 'Guest'; ?>
    </span>
  </div>
</div>


</div>





      <!-- Page Content Start -->
      <div class="p-3">
