<?php 
//  session_start();
 include 'incl/header.php';
 include 'incl/nav.php';
 ?>
 <div class="mt-5">&nbsp
 </div>
<section class="banner-section menu-banner mt-5 rounded-2">
  <div class="container text-center mt-5">
    <h1 class="menu-heading">Our Menu</h1>
    <nav>
      <ol class="breadcrumb breadcrumb-custom justify-content-center">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Menu</li>
      </ol>
    </nav>
  </div>
</section>


<style>
  .banner-section.menu-banner {
    background: url('https://restaurantindia.s3.ap-south-1.amazonaws.com/s3fs-public/2024-04/fast-food.jpg') no-repeat center center;
    background-size: cover;
    padding: 200px 0 60px;
    position: relative;
    color: #fff;
    background-attachment: fixed;
    height: 540px;
    width: 96% !important;
    align-item: center;
    margin: 0 auto;
  }

  .menu-heading {
    font-size: 48px;
    font-weight: bold;
    text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.6);
    margin-bottom: 20px;
  }

  .breadcrumb-custom {
    background-color: transparent;
    padding: 0;
    margin: 0;
    font-size: 18px;
  }

  .breadcrumb-custom .breadcrumb-item a {
    color: #ffe28a;
    text-decoration: none;
    font-weight: 500;
  }

  .breadcrumb-custom .breadcrumb-item.active {
    color: #fff8dc;
    font-weight: 600;
  }
</style>

