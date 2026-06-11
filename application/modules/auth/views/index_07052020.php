<!-- ================================================================== -->
<!-- <body class="hold-transition login-page" style="background: url('<?=base_url('awedget/img/bg3.jpg')?>') center;"> -->
<body class="hold-transition login-page" style="background: #f8f8f8; border-top:15px solid #0455A6; border-bottom:10px solid #F0166A">
<div class="login-box" style="width: 1100px;">
  <div class="login-logo" style="float:left; width:550px;">
  <a href="<?=base_url()?>">
  <img src="<?=base_url('awedget/img/logo.png')?>" style="width:80%">
  </a>
  <!-- <br><b style="font-weight: 700">Land Management System</b></a> -->
  </div>
  <!-- /.login-logo -->
  <div class="card" style="float:right;width:550px;margin-top:100px;">
    <div class="card-body login-card-body">
      <!-- <p class="login-box-msg" style="font-size:26px;font-weight:700;color: #3e3c3c;">LOGIN TO YOUR ACCOUNT</p> -->

      <div id="infoMessage"><?php echo $message; ?></div>

      <?php echo form_open("auth/login"); ?>
         <!-- <form action="login" method="post"> -->
        
       <!--  <div class="input-group mb-3">
          <input type="password" name = 'password' id='password' class="form-control" placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div> -->
        <div class="input-group mb-3">
          <!-- <div class="col-6">
            <button type="submit" class="btn btn-primary btn-block">New User</button>
          </div>
          <div class="col-6">
            <button type="submit" class="btn btn-primary btn-block">Log In</button>
          </div> -->
          <!-- /.col -->
          <!-- <div class="col-4">
            <a class="btn btn-primary btn-block" href="<?=base_url('auth/create_user')?>" class="text-center">Sign Up</a>
          </div> -->
          <!-- /.col -->
        </div>
      <!-- </form> -->
      <?php echo form_close(); ?>
      <div class="social-auth-links text-center mb-3">
        <!-- <p>- OR -</p> -->
        <a href="<?=base_url('auth/login')?>" title="Put your car registration and password to get access." class="btn btn-block btn-primary">
          Log In
        </a>
        <span>Put your car registration and password to get access.</span>
      </div>
      <div class="social-auth-links text-center mb-3">
        <p>- OR -</p>
        <a href="<?=base_url('auth/create_user')?>" title="Put details and obtain a log in and password." class="btn btn-block btn-primary">
          New User
        </a>
        <span>Put details and obtain a log in and password.</span>
      </div>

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
      <!-- <div class="input-group mb-3">
        <div class="col-12">
          <div class="icheck-primary">
            <a  href="<?=base_url('forgot_password')?>">Forgot Your Password ?</a>
          </div>
        </div>
      </div> -->
    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->

<style type="text/css">
  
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