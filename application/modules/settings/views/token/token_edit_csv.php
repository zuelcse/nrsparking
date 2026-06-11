<section class="content-header">
   <div class="container-fluid">
      <div class="row mb-2">
         <div class="col-sm-6"> <h1><?=$meta_title?></h1> </div>
         <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
               <li class="breadcrumb-item"><a href="<?=base_url()?>">Home</a></li>
               <li class="breadcrumb-item active">Settings</li>
               <li class="breadcrumb-item active"><?=$meta_title?></li>
            </ol>
         </div>
      </div>
   </div><!-- /.container-fluid -->
</section>

<section class="content">
   <div class="container-fluid">
      <div class="row">
         <div class="col-md-12">
            <div class="card card-info">
               <div class="card-header">
                  <h3 class="card-title"><?=$meta_title?></h3>
                  <a class="btn btn-primary btn-sm float-right" href="<?=base_url('settings/token')?>">List</a>
               </div>
               <div><?php //echo validation_errors(); ?></div>
               <?php if($this->session->flashdata('success')):?>
                  <div class="alert alert-success">
                     <a class="close" data-dismiss="alert">&times;</a>
                     <?php echo $this->session->flashdata('success');;?>
                  </div>
               <?php endif; ?>
               <?php echo form_open_multipart("settings/token_edit_csv");?>
               <div class="card-body">
                  <div class="row">
                     <div class="col-md-3 text-center">
                        <a href="../uploads/SampleTokenEditFile.csv" download class="btn btn-secondary">Sample CSV File Download</a>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <div><?php echo form_error('csv_file'); ?></div>
                           <div class="input-group">
                              <div class="custom-file">
                                 <input type="file" class="custom-file-input" name="csv_file" id="csv_file">
                                 <label class="form-control custom-file-label" for="csv_file">Choose CSV Token File</label>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-1">
                        <div class="form-group">
                           <?php echo form_submit('file_upload', 'Upload', 'class="btn btn-primary text-center"'); ?>
                        </div>
                     </div>
                     <!-- <div class="col-md-1">
                        <div class="form-group">
                        <p class="text-center">OR</p>
                        </div>
                     </div>
                     <div class="col-md-3 text-center">
                        <div class="form-group">
                           <div><?php echo form_error('token_no'); ?></div>
                           <input type="text" name="token_no" id="token_no" placeholder="Token No." value="<?=set_value('token_no')?>" class="form-control">
                        </div>
                     </div>
                     <div class="col-md-1 text-center">
                        <div class="form-group">
                           <?php echo form_submit('token_save', 'Save', 'class="btn btn-primary text-center"'); ?>
                        </div>
                     </div>  --> 
                  </div>
               </div>
               
               <div class="card-footer">
                     <?php // echo form_submit('submit', 'Save', 'class="btn btn-primary float-right"'); ?>
               </div>
               <?php echo form_close();?>
            </div>
         </div>
      </div>
</div><!-- /.container-fluid -->
</section>

<script>
   // Add the following code if you want the name of the file appear on select
   $(".custom-file-input").on("change", function() {
      var fileName = $(this).val().split("\\").pop();
      $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
   });
</script>