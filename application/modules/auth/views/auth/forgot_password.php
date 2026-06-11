<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    
    <!--====== Title ======-->
    <title><?=$domain_title?></title>
    
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="<?=base_url()?>awedget/img/logo-final.png" type="image/png">
        
    <!--====== Magnific Popup CSS ======-->
    <link rel="stylesheet" href="<?=base_url()?>awedget/frontend/css/magnific-popup.css">
        
    <!--====== Slick CSS ======-->
    <link rel="stylesheet" href="<?=base_url()?>awedget/frontend/css/slick.css">
        
    <!--====== Line Icons CSS ======-->
    <link rel="stylesheet" href="<?=base_url()?>awedget/frontend/css/LineIcons.css">
        
    <!--====== Bootstrap CSS ======-->
    <link rel="stylesheet" href="<?=base_url()?>awedget/frontend/css/bootstrap.min.css">
    
    <!--====== Default CSS ======-->
    <link rel="stylesheet" href="<?=base_url()?>awedget/frontend/css/default.css">
    
    <!--====== Style CSS ======-->
    <link rel="stylesheet" href="<?=base_url()?>awedget/frontend/css/style.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
    
</head>


<body class="hold-transition login-page" style="background: #f8f8f8;">
<section class="navbar-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="navbar navbar-expand-lg">
                       
                        <a class="navbar-brand" href="<?=base_url()?>">
                            <img style="width: 80px;" src="<?=base_url()?>awedget/img/logo-final.png" alt="Logo">
                        </a>
                        
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarTwo" aria-controls="navbarTwo" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse sub-menu-bar" id="navbarTwo">
                            <ul class="navbar-nav m-auto">
                                <li class="nav-item active"><a href="<?=base_url()?>">home</a></li>
                                <!-- <li class="nav-item"><a class="page-scroll" href="#services">Services</a></li> -->
                                <!-- <li class="nav-item"><a class="page-scroll" href="#portfolio">Portfolio</a></li> -->
                                <li class="nav-item"><a href="<?=base_url('about-us')?>">About Us</a></li>
                                <li class="nav-item"><a href="<?=base_url('pricing')?>">Pricing</a></li>
                                <!-- <li class="nav-item"><a class="page-scroll" href="#team">Team</a></li> -->
                                <li class="nav-item"><a href="<?=base_url('contact-us')?>">Contact our Team</a></li>
                                <li class="nav-item"><a href="<?=base_url('booking-on-the-run')?>">Booking on the run</a></li>
                            </ul>
                        </div>
                        
                        <div class="navbar-btn d-none d-sm-inline-block">
                            <div class="form-input light-rounded-buttons">
                                <button class="main-btn light-rounded-two"><a class="main-btn rounded-one" href="<?=base_url('home')?>">SIGN UP AND BOOK HERE</a></button></li>
                            </div>
                        </div>
                    </nav> <!-- navbar -->
                </div>
            </div>
        </div> <!-- container -->
    </section>

<div class="login-box" style="width: 400px;top:50px;position:relative;">
  <div class="login-logo">
    <a href="<?=base_url()?>"><b>CPMS</b><div style="font-size: 22px;font-weight: bold;">Car Parking Management Software</div></a>
  </div>
  <!-- /.login-logo -->
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg" style="font-size:13px;">You forgot your password? Here you can easily retrieve a new password.</p>
      <div id="infoMessage"><?php echo $message; ?></div>
      <!-- <form action="auth/forgot_password" method="post"> -->
         <?php echo form_open("forgot_password"); ?>

        <div class="input-group mb-3">
          <input type="text" class="form-control" name='identity' id='identity' placeholder="Username or car number">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block">Send Mail</button>
          </div>
          <!-- /.col -->
        </div>
      <!-- </form> -->
      <?php echo form_close(); ?>

      <p class="mt-3 mb-1">
        <a href="<?=base_url('login')?>">Login to my account</a>
      </p>
      <p class="mb-0">
        <!-- <a href="<?=base_url('auth/create_user')?>" class="text-center">Register a new membership</a> -->
      </p>
    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->

<section class="footer-area footer-dark" style="margin-bottom:0em;width:100%; top:122px!important;position:relative;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="copyright" style="padding-top:15px;text-align:center;">
                        <p class="text">&copy; Copyright <?=date('Y')?> | National Recruitment services (NRS) Parking | All Rights Reserved

                        </p>
                    </div>
                </div>
            </div>
        </div> <!-- container -->
</section>
<style type="text/css">
  html,body{
   width: 100%;
   height: 100%;
   margin:0px;
   padding:0px;
   overflow-x: hidden; 
}
  </style>
  

