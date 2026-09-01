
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
          <div class="card-body">
            <div id="infoMessage"><?php echo $message; ?></div>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
          <!-- <form action="<?=base_url('manage_user/edit_user/'.$user->id)?>" method="post"> -->
          <?php echo form_open(uri_string());?>
            <div class="row">
              <div class="col-md-6">
                <div class="card card-info">
                  <div class="card-header">
                    <h3 class="card-title">Information </h3>
                    
                  </div>
                  <!-- <div id="infoMessage"><?php echo $message; ?></div> -->
                  <div class="card-body">
                  <!-- /.form-group -->
                    <div class="input-group mb-3">
                      <input type="text" name="title_name" value="<?=set_value('title_name',$user->title_name)?>" class="form-control" placeholder="Title Name (Mr, Mrs, Miss, Ms, Dr, ....)">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-user"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <input type="text" name="first_name" required="required" value="<?=set_value('first_name',$user->first_name)?>" class="form-control" placeholder="First Name">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-user"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <input type="text" name="middle_name" value="<?=set_value('middle_name',$user->last_name)?>" class="form-control" placeholder="Middle Name">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-user"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <input type="text" name="surname" value="<?=set_value('surname',$user->surname)?>" class="form-control" placeholder="Surname">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-user"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <input type="email" name="email" required="required" value="<?=set_value('email',$user->email)?>" class="form-control" placeholder="Email Address">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-envelope"></span>
                        </div>
                      </div>
                    </div>
<!--                     <div class="input-group mb-3">
                      <input type="email" name="confirm_email" required="required" value="<?=set_value('confirm_email',$user->email)?>" class="form-control" placeholder="Confirm Email Address">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-envelope"></span>
                        </div>
                      </div>
                    </div> -->
                    
                    <div class="input-group mb-3">
                      <input type="text" name="identity" required="required" value="<?=set_value('identity',$user->username)?>" class="form-control" placeholder="Car Registration Number" title="Maximum 7 characters">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-car"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <input type="text" name="brand_model" value="<?=set_value('brand_model',$user->brand_model)?>" class="form-control" placeholder="Car Make and Model">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-car"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <input type="text" name="company" value="<?=set_value('company',$user->company)?>" class="form-control" placeholder="Company Name (if applicable)">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-building"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <input type="text" name="area_code" value="<?=set_value('area_code',$user->area_code)?>" class="form-control" placeholder="Work Number (Area code space)">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-car"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <input type="text" name='phone' required="required" maxlength="15" value="<?=set_value('phone',$user->phone)?>" class="form-control" placeholder="Mobile No.">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-phone"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <input type="text" name="address" required="required" value="<?=set_value('address',$user->address)?>" class="form-control" placeholder="Address">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-map-marker-alt"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <?php echo form_error('state');
                      $more_attr = 'class="form-control" required id="state" title="State"';
                      echo form_dropdown('state', $state, set_value('state',$user->state_id), $more_attr);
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
                          <input class="custom-control-input" type="radio" name="gender" required="required" id="customRadio1" value="1" <?=set_value('gender',$user->gender)==1?'checked':''?> >
                          <label for="customRadio1" class="custom-control-label">Male</label>
                        </div>
                      </div>
                      <div class="col-6">
                        <div class="custom-control custom-radio">
                          <input class="custom-control-input" type="radio" name="gender" id="customRadio2" value="0" <?=set_value('gender',$user->gender)==0?'checked':''?>>
                          <label for="customRadio2" class="custom-control-label">Female</label>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <input type="password" name='password' value="<?=set_value('password')?>" maxlength="20" class="form-control" placeholder="Password should be 8 characters">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-lock"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <input type="password" name='password_confirm' value="<?=set_value('password_confirm')?>" maxlength="20" class="form-control" placeholder="Retype password">
                      <div class="input-group-append">
                        <div class="input-group-text">
                          <span class="fas fa-lock"></span>
                        </div>
                      </div>
                    </div>
                    <div class="input-group mb-3">
                      <textarea name="note" rows="5" class="form-control" placeholder="Note"><?=set_value('note',$user->note)?></textarea>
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
                <!-- iCheck -->
                <div class="card card-success">
                  <div class="card-header">
                    <h3 class="card-title">Roles </h3>
                  </div>
                  <div class="card-body">
                    <!-- Minimal style -->
                    <div class="row">
                      <?php foreach($groups as $val){?>
                      <div class="col-sm-6">
                        <!-- checkbox -->
                        <div class="form-group clearfix">
                          <div class="icheck-success d-inline">
                          <?php
                            $gID=$val['id'];
                            $checked = null;
                            $item = null;
                            foreach($currentGroups as $grp) {
                              if ($gID == $grp->id) {
                                $checked= ' checked="checked"';
                              break;
                              }
                            }
                          ?>
                            <input type="checkbox" <?=$checked?> name="role[]" value="<?=$val['id']?>" id="checkboxPrimary<?=$val['id']?>">
                            <label for="checkboxPrimary<?=$val['id']?>"> <?=$val['description']?></label>
                          </div>
                        </div>
                      </div>
                      <?php }?>
                    </div>
                  </div>
                </div>
                <!-- /.card -->
              </div>
              <!-- /.col -->

              <!-- /.col -->
              <div class="col-md-12">
                <div class="card card-success">
                  <div class="card-header">
                    <h3 class="card-title">Cars Information</h3>
                  </div>
                  <div class="card-body">
                    <!-- Column Titles -->
                    <div class="row font-weight-bold mb-2 text-center">
                      <div class="col-md-4"> Car Registration Number </div>
                      <div class="col-md-4"> Car Make and Model </div>
                      <div class="col-md-3"> Status </div>
                    </div>
                    <!-- Multiple Cars --> 
                    <?php foreach ($cars as $key => $car) { ?> 
                    <div class="row mb-2">
                      <!-- Hidden ID -->
                      <input type="hidden" name="cars[<?= $key ?>][id]" value="<?= $car->id ?>">
                      <div class="col-md-4">
                        <input type="text" name="cars[<?= $key ?>][reg_no]" value="<?= set_value("cars[$key][reg_no]",$car->reg_no) ?>" class="form-control form-control-sm">
                      </div>
                      <div class="col-md-4">
                        <input type="text" name="cars[<?= $key ?>][brand_model]" value="<?= set_value("cars[$key][brand_model]",$car->brand_model) ?>" class="form-control form-control-sm">
                      </div>
                      <div class="col-md-3">
                        <select name="cars[<?= $key ?>][status]" class="form-control form-control-sm">
                          <option value="1" <?= $car->status == 1 ? 'selected' : '' ?>> Enable </option>
                          <option value="0" <?= $car->status == 0 ? 'selected' : '' ?>> Disable </option>
                        </select>
                      </div>
                    </div> 
                    <?php } ?>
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
            <!-- </form> -->
            <?php echo form_hidden('id', $user->id);?>
            <?php echo form_hidden($csrf); ?>

            <?php echo form_close();?>
            <!-- /.row -->
          </div>
          <!-- /.card-body -->
        </div>
      </div><!-- /.container-fluid -->
    </section>