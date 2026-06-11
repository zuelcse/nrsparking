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


<body class="hold-transition register-page">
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
<div class="register-box" style="top:140px!important; position:relative;">
  <div class="register-logo">
    <a href="javascript:history.back()">NRS <b>CPMS</b></a>
  </div>

  <div class="card">
    <div class="card-body register-card-body">
      <p class="login-box-msg">Register a new membership</p>
      <div id="infoMessage"><?php echo $message; ?></div>
      <?php echo form_open("auth/create_user"); ?>
      <!-- <form action="create_user" method="post"> -->
        <div class="input-group mb-3">
          <input type="text" name="title_name" required="required" value="<?=set_value('title_name')?>" class="form-control" placeholder="Title Name (Mr, Mrs, Miss, Ms, Dr, ....)">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" name="first_name" required="required" value="<?=set_value('first_name')?>" class="form-control" placeholder="First Name">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" name="middle_name" value="<?=set_value('middle_name')?>" class="form-control" placeholder="Middle Name">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" name="surname" required="required" value="<?=set_value('surname')?>" class="form-control" placeholder="Surname">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="email" name="email" required="required" value="<?=set_value('email')?>" class="form-control" placeholder="Email Address">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="email" name="confirm_email" required="required" value="<?=set_value('confirm_email')?>" class="form-control" placeholder="Confirm Email Address">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name='password' required="required" value="<?=set_value('password')?>" maxlength="20" class="form-control" placeholder="Password should be 8 characters">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name='password_confirm' required="required" value="<?=set_value('password_confirm')?>" maxlength="20" class="form-control" placeholder="Retype password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <!-- <input type="text" name="identity" required="required" value="<?=set_value('identity')?>" class="form-control" placeholder="Car Registration Number" pattern="(?=.*\d)(?=.*[A-Za-z]).{6,7}" title="Must contain at least one  number and one letter (uppercase or lowercase), and at least 6 or maximum 7 characters"> -->
          <input type="text" name="identity" required="required" value="<?=set_value('identity')?>" class="form-control" placeholder="Car Registration Number" title="Maximum 7 characters">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-car"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" name="brand_model" required="required" value="<?=set_value('brand_model')?>" class="form-control" placeholder="Car Make and Model">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-car"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" name="company" value="<?=set_value('company')?>" class="form-control" placeholder="Company Name (if applicable)">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-building"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" name="area_code" value="<?=set_value('area_code')?>" class="form-control" placeholder="Work Number (Area code space)">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-car"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" name='phone' required="required" maxlength="15" value="<?=set_value('phone')?>" class="form-control" placeholder="Mobile No.">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-phone"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" name="address" required="required" value="<?=set_value('address')?>" class="form-control" placeholder="Address">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-map-marker-alt"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <?php echo form_error('state');
          $more_attr = 'class="form-control" required id="state" title="State"';
          echo form_dropdown('state', $state, set_value('state'), $more_attr);
          ?>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-map-marker-alt"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <div class="col-6">
            <div class="custom-control custom-radio">
              <input class="custom-control-input" type="radio" name="gender" required="required" id="customRadio1" value="1" <?=set_value('gender')==1?'checked':''?> >
              <label for="customRadio1" class="custom-control-label">Male</label>
            </div>
          </div>
          <div class="col-6">
            <div class="custom-control custom-radio">
              <input class="custom-control-input" type="radio" name="gender" id="customRadio2" value="0" <?=set_value('gender')==0?'checked':''?>>
              <label for="customRadio2" class="custom-control-label">Female</label>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <div class="col-8">
            <div class="icheck-primary">

            <!-- <a href="<?=base_url()?>" class="text-center">I already have a membership</a> -->
            <a href="<?=base_url('login')?>" class="text-center" style="font-size:13px;">I am already registered!</a>
            </div>
          </div>
          <!-- /.col -->

          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block" style="font-size:12px;">Register</button>
          </div>
          </div>
          <!-- /.col -->
        </div>
      <!-- </form> -->
      <?php echo form_close(); ?>
<!--
      <div class="social-auth-links text-center">
        <p>- OR -</p>
        <a href="#" class="btn btn-block btn-primary">
          <i class="fab fa-facebook mr-2"></i>
          Sign up using Facebook
        </a>
        <a href="#" class="btn btn-block btn-danger">
          <i class="fab fa-google-plus mr-2"></i>
          Sign up using Google+
        </a>
      </div> -->


    </div>
    <!-- /.form-box -->
  </div><!-- /.card -->
</div>
<!-- /.register-box -->

<section class="footer-area footer-dark" style="margin-bottom:0em;width:100%; top:122px!important;position:relative;">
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
  </style>
