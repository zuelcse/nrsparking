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


<!-- ================================================================== -->
<!-- <body class="hold-transition login-page" style="background: url('<?=base_url('awedget/img/bg3.jpg')?>') center;"> -->
<body class="hold-transition login-page" style="background: #f8f8f8;">
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-P5M6JTT" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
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
                                <button class="main-btn light-rounded-two"><a class="main-btn rounded-one" href="<?=base_url('create_user')?>">SIGN UP AND BOOK HERE</a></button></li>
                            </div>
                        </div>
                    </nav> <!-- navbar -->
                </div>
            </div>
        </div> <!-- container -->
    </section>
    
<div class="login-box" style="width: 1100px;">
  <div class="login-logo" style="float:left; width:550px;top:60px;position:relative;">
  <a href="javascript:history.back()">
  <img src="<?=base_url('awedget/img/logo.png')?>" style="width:80%">
  </a>
  <!-- <br><b style="font-weight: 700">Land Management System</b></a> -->
  </div>
  <!-- /.login-logo -->
  <div class="card" style="float:right;width:550px;margin-top:75px;top:60px;position:relative;">
    <div class="card-body login-card-body">
      <p class="login-box-msg" style="font-size:26px;font-weight:700;color: #3e3c3c;">LOGIN TO YOUR ACCOUNT</p>

      <div id="infoMessage"><?php echo $message; ?></div>

      <?php echo form_open("auth/login"); ?>
         <!-- <form action="login" method="post"> -->
        <div class="input-group mb-3">
          <input type="text" name='identity' id='identity' class="form-control" placeholder="Username or Email or Car Registration Number" >
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name = 'password' id='password' class="form-control" placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="remember" name="remember" value='1'>
              <label for="remember">
                Remember Me
              </label>
            </div>
          </div>
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Log In</button>
          </div>
          <!-- /.col -->
          <!-- <div class="col-4">
            <a class="btn btn-primary btn-block" href="<?=base_url('auth/create_user')?>" class="text-center">Sign Up</a>
          </div> -->
          <!-- /.col -->
        </div>
      <!-- </form> -->
      <?php echo form_close(); ?>
      <!-- <div class="social-auth-links text-center mb-3">
        <p>- OR -</p>
        <a href="<?=base_url('auth/create_user')?>" class="btn btn-block btn-primary">
          Registration
        </a>
      </div> -->

      <!-- <div class="social-auth-links text-center mb-3">
        <p>- OR -</p>
        <a href="#" class="btn btn-block btn-primary">
          <i class="fab fa-facebook mr-2"></i> Sign in using Facebook
        </a>
        <a href="#" class="btn btn-block btn-danger">
          <i class="fab fa-google-plus mr-2"></i> Sign in using Google+
        </a>
      </div> -->
      <!-- /.social-auth-links -->
      <!-- <div class="input-group mb-3">
        <div class="col-12">
          <div class="icheck-primary">
            <a class="btn btn-primary btn-block" href="<?=base_url('auth/create_user')?>" class="text-center">Register a new membership</a>
          </div>
        </div>
      </div> -->
      <div class="input-group mb-3">
        <div class="col-12">
          <div class="icheck-primary">
            <a style="float: left;" href="<?=base_url('forgot_password')?>">Forgot Your Password ?</a>
            <a style="float: right;" href="<?=base_url('auth/create_user')?>">Register a new membership!</a>
          </div>
        </div>
      </div>
    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->
<section class="footer-area footer-dark" style="margin-bottom:0em;width:100%; top:77px!important;position:relative;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-8">
                    <div class="copyright" style="padding-top:15px;text-align:center;">
                        <p class="text">&copy; Copyright <?=date('Y')?> | National Recruitment services (NRS) Parking | All Rights Reserved

                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <ul class="social" style="padding-top:10px;">
                        <li><a href="https://www.facebook.com/nrsparking"><i class="lni lni-facebook-filled"></i></a></li>
                        <li><a href="https://www.twitter.com/nrs_parking"><i class="lni lni-twitter-original"></i></a></li>
                        <li><a href="https://www.instagram.com/nrsparking"><i class="lni lni-instagram-original"></i></a></li>
                        <li><a href="https://www.linkedin.com/company/nrs-parking"><i class="lni lni-linkedin-original"></i></a></li>
                        <li><a href="https://www.pinterest.com/nrsparking"><i class="lni lni-pinterest"></i></a></li>
                    </ul>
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
  
  @media all and (max-width: 1024px) {
    .card{
      width: 40%!important;
      left: -80px;
    }
}

@media all and (max-width: 768px) {
    .login-logo{
      width: 40%!important;
      left: 124px!important;
      position: relative;
    }

    .card{
      width: 37%!important;
      left: -180px!important;
      top: 40px!important;
    }
}
@media all and (max-width: 425px) {
  .login-logo{
    display: none;
  }
  .card{
    width: 30%!important;
    left: -381px!important;
    top: 0px!important;
  }
}
@media all and (max-width: 320px) {
  .card{
    width: 28%!important;
    left: -397px!important;
    top: 0px!important;
  }
}


</style>

<!--====== Jquery js ======-->
    <script src="<?=base_url()?>awedget/frontend/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="<?=base_url()?>awedget/frontend/js/vendor/modernizr-3.7.1.min.js"></script>
    
    <!--====== Bootstrap js ======-->
    <script src="<?=base_url()?>awedget/frontend/js/popper.min.js"></script>
    <script src="<?=base_url()?>awedget/frontend/js/bootstrap.min.js"></script>
    
    <!--====== Slick js ======-->
    <script src="<?=base_url()?>awedget/frontend/js/slick.min.js"></script>
    
    <!--====== Magnific Popup js ======-->
    <script src="<?=base_url()?>awedget/frontend/js/jquery.magnific-popup.min.js"></script>
    
    <!--====== Ajax Contact js ======-->
    <script src="<?=base_url()?>awedget/frontend/js/ajax-contact.js"></script>
    
    <!--====== Isotope js ======-->
    <script src="<?=base_url()?>awedget/frontend/js/imagesloaded.pkgd.min.js"></script>
    <script src="<?=base_url()?>awedget/frontend/js/isotope.pkgd.min.js"></script>
    
    <!--====== Scrolling Nav js ======-->
    <script src="<?=base_url()?>awedget/frontend/js/jquery.easing.min.js"></script>
    <script src="<?=base_url()?>awedget/frontend/js/scrolling-nav.js"></script>
    
    <!--====== Main js ======-->
    <script src="<?=base_url()?>awedget/frontend/js/main.js"></script>

    
</body>

</html>
