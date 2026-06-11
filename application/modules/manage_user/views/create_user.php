
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>User Form</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?=base_url()?>">Home</a></li>
              <li class="breadcrumb-item active">User Form</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- SELECT2 EXAMPLE -->
        <div class="card card-default">
          <div class="card-header">
            <h3 class="card-title">User Information</h3>
            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
              <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-remove"></i></button>
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
          <form action="<?=base_url('manage_user/create_user')?>" method="post">
            <div class="row">
              <div class="col-md-6">
                <div class="card card-info">
                  <div class="card-header">
                    <h3 class="card-title">Information </h3>
                  </div>
                  <div class="card-body">
                  <!-- /.form-group -->
                    <div id="infoMessage"><?php echo $message; ?></div>
                    <div class="input-group mb-3">
                      <input type="text" name="first_name" required="required" value="<?=set_value('first_name')?>" class="form-control form-control-sm" placeholder="Name">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-user"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <input type="test" name="identity" required="required" value="<?=set_value('identity')?>" class="form-control form-control-sm" placeholder="Username or Car Registration">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-user"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <input type="text" name="brand_model" required="required" value="<?=set_value('brand_model')?>" class="form-control form-control-sm" placeholder="Car Make and Model">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-car"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <input type="text" name="company" required="required" value="<?=set_value('company')?>" class="form-control form-control-sm" placeholder="Company Name (if applicable)">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-car"></span>
                        </div>
                      </div>
                    </div>

                    <!-- <div class="input-group mb-3">
                      <input type="text" minlength="7" name="car_registration_no" required="required" value="<?=set_value('car_registration_no')?>" class="form-control form-control-sm" placeholder="Car Registration (if Applicable)">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-car"></span>
                        </div>
                      </div>
                    </div> -->
                    <div class="input-group mb-3">
                      <input type="text" name="address" required="required" value="<?=set_value('address')?>" class="form-control form-control-sm" placeholder="Address">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-map-marker-alt"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <?php echo form_error('state');
                      $more_attr = 'class="form-control form-control-sm" required id="state" title="State"';
                      echo form_dropdown('state', $state, set_value('state'), $more_attr);
                      ?>
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-map-marker-alt"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <input type="text" name='phone' required="required" maxlength="15" value="<?=set_value('phone')?>" class="form-control form-control-sm" placeholder="Mobile No.">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-phone"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <input type="email" name="email" required="required" value="<?=set_value('email')?>" class="form-control form-control-sm" placeholder="Email">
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
                      <input type="password" name='password' required="required" value="<?=set_value('password')?>" class="form-control form-control-sm" placeholder="Password">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-lock"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <input type="password" name='password_confirm' required="required" value="<?=set_value('password_confirm')?>" class="form-control form-control-sm" placeholder="Retype password">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-lock"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <textarea name="note" rows="5" class="form-control" placeholder="Note"><?=set_value('note')?></textarea>
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-pen"></span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /.form-group -->
              </div>
              <!-- /.col -->
              <div class="col-md-6">
                <div class="card card-success">
                  <div class="card-header">
                    <h3 class="card-title">Roles </h3>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <?php foreach($roles as $val){?>
                      <div class="col-sm-6">
                        <div class="form-group clearfix">
                          <div class="icheck-success d-inline">
                            <input type="checkbox" name="role[]" value="<?=$val['id']?>" id="checkboxPrimary<?=$val['id']?>">
                            <label for="checkboxPrimary<?=$val['id']?>"> <?=$val['description']?></label>
                          </div>
                        </div>
                      </div>
                      <?php }?>
                    </div>
                  </div>
                </div>
              </div>
              <!-- /.col -->
              <div class="col-sm-12">
                <div class="col-4">
                  <button type="submit" class="btn btn-primary btn-block">Submit</button>
                </div>
              </div>
            </div>
            </form>
            <!-- /.row -->
          </div>
          <!-- /.card-body -->
        </div>
      </div><!-- /.container-fluid -->
    </section>