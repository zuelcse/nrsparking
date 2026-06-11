<section class="content-header">
   <div class="container-fluid">
      <div class="row mb-2">
         <div class="col-sm-6">
            <h1><?=$meta_title?></h1>
         </div>
         <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
               <li class="breadcrumb-item"><a href="<?=base_url('dashboard')?>">Home</a></li>
               <li class="breadcrumb-item active"><?=$meta_title?></li>
            </ol>
         </div>
      </div>
   </div> <!-- /.container-fluid -->
</section>



<section class="content">
   <div class="container-fluid">
      <div class="row">
         <div class="col-md-6">
            <div class="card card-success">
               <div class="card-header">
                  <h3 class="card-title"><?php echo lang('change_password_heading'); ?></h3>
               </div>

               <div id="infoMessage"><?php echo $message; ?></div>

               <?php echo form_open("my_profile/change_password"); ?>
               <div class="card-body">
                  <div class="form-group">
                     <label><?php echo lang('change_password_old_password_label', 'old_password'); ?></label>
                     <?php echo form_input($old_password); ?>
                  </div>
                  <div class="form-group">
                     <label><?php echo sprintf(lang('change_password_new_password_label'), $min_password_length); ?></label>
                     <?php echo form_input($new_password); ?>
                  </div>
                  <div class="form-group">
                     <label><?php echo lang('change_password_new_password_confirm_label', 'new_password_confirm'); ?> </label>
                     <?php echo form_input($new_password_confirm); ?>
                  </div>
               </div> <!-- /.card-body -->

               <div class="card-footer">
                  <!-- <button type="submit" class="btn btn-primary pull-right">Submit</button> -->
                  <?php echo form_submit('submit', lang('change_password_submit_btn'), 'class="btn btn-primary float-right"'); ?>
               </div>
               <?php echo form_input($user_id); ?>
               <?php echo form_close(); ?>
            </div> <!-- /.card -->

         </div> <!--/.col (left) -->

      </div> <!-- /.row -->
   </div> <!-- /.container-fluid -->
</section>
