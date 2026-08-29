<?php 
//  session_start();
 include 'incl/header.php';
 include 'incl/nav.php';
 ?>
 <div class="mt-5">&nbsp
 </div>
<section class="banner-section menu-banner mt-5 rounded-2">
  <div class="container text-center mt-5">
    <h1 class="menu-heading">Our Android App</h1>
    <nav>
      <ol class="breadcrumb breadcrumb-custom justify-content-center">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Mobile App</li>
      </ol>
    </nav>
  </div>
</section>


<style>
  .banner-section.menu-banner {
    background: url('https://scontent.fccu25-1.fna.fbcdn.net/v/t39.30808-6/480732849_1182284373394314_4618068275012665449_n.jpg?stp=dst-jpg_s960x960_tt6&_nc_cat=102&ccb=1-7&_nc_sid=cc71e4&_nc_ohc=zvYcd4DTsT8Q7kNvwGa4PQf&_nc_oc=AdmgmSAPOCwGovLR3npWu6pNdmBgCvcxmRWsikNg1D-sKXWJK0PQmud5LLbgWLg9P5KaNDZ-HkHGFS85N8yLE2b2&_nc_zt=23&_nc_ht=scontent.fccu25-1.fna&_nc_gid=gPWj8boYNXY_WPOVw_Zv1w&oh=00_AfQQ6crrYtc3bf9YuJE8k50af7rN7wJN23eypPldYlmpew&oe=689138FA') no-repeat center center;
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
<section class="mobile-app-section">
  <div class="container">
    <div class="row align-items-center">
      
      <div class="col-md-6 text-content">
        <h2>Get the App & Order on the Go!</h2>
        <p>Enjoy delicious meals delivered to your doorstep. Track your order in real-time, earn rewards, and experience faster checkout — all from your phone.</p>
        <div class="app-buttons">
          <a href="#" class="btn-app">
            <img src="https://freelogopng.com/images/all_img/1664287128google-play-store-logo-png.png" alt="Download on Google Play" class="rounded-3">
          </a>
          <a href="#" class="btn-app">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS17Dlfop0XoXj0yd3Q_B_io3z4W6koxAOpYg&s" alt="Download on the App Store" class="rounded-3">
          </a>
        </div>
      </div>

      <!-- <div class="col-md-6">
        <img src="images/mobile-mockup.png" alt="Mobile App Preview" class="img-fluid app-mockup">
      </div> -->

    </div>
  </div>
</section>

<style>
.mobile-app-section {
  background: #ffffff;
  padding: 80px 0;
}

.mobile-app-section h2 {
  font-size: 36px;
  font-weight: bold;
  margin-bottom: 20px;
  color: #333;
}

.mobile-app-section p {
  font-size: 18px;
  color: #666;
  margin-bottom: 30px;
}

.app-buttons .btn-app {
  display: inline-block;
  margin-right: 15px;
}

.app-buttons img {
  height: 50px;
  transition: transform 0.3s ease;
}

.app-buttons img:hover {
  transform: scale(1.05);
}

.app-mockup {
  max-width: 100%;
  border-radius: 12px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}
</style>

<?php 
//  include 'sections/clientapproach.php';
 include 'incl/footer.php';

?>