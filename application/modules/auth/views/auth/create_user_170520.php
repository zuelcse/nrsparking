<body class="hold-transition register-page">
<div class="register-box">
  <div class="register-logo">
    <a href="<?=base_url()?>"><b>CPMS</b></a>
  </div>

  <div class="card">
    <div class="card-body register-card-body">
      <p class="login-box-msg">Register a new membership</p>
      <div id="infoMessage"><?php echo $message; ?></div>
      <?php echo form_open("auth/create_user"); ?>
      <!-- <form action="create_user" method="post"> -->
        <div class="input-group mb-3">
          <input type="text" name="first_name" required="required" value="<?=set_value('first_name')?>" class="form-control" placeholder="Name">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" name="identity" required="required" value="<?=set_value('identity')?>" class="form-control" placeholder="Car Number">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-car"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" name="car_name" required="required" value="<?=set_value('car_name')?>" class="form-control" placeholder="Car Name">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-car"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" minlength="7" name="car_registration_no" required="required" value="<?=set_value('car_registration_no')?>" class="form-control" placeholder="Car Registration">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-car"></span>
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
          <input type="text" name='phone' required="required" maxlength="15" value="<?=set_value('phone')?>" class="form-control" placeholder="Mobile No.">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-phone"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="email" name="email" required="required" value="<?=set_value('email')?>" class="form-control" placeholder="Email">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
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
          <div class="col-8">
            <div class="icheck-primary">

            <!-- <a href="<?=base_url()?>" class="text-center">I already have a membership</a> -->
            <a href="<?=base_url()?>" class="text-center">I am already registered!</a>
            </div>
          </div>
          <!-- /.col -->

          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Register</button>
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
