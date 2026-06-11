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
            <div class="card card-success">
               <div class="card-header">
                  <h3 class="card-title"><?=$meta_title?></h3>
                  <a class="btn btn-primary btn-sm float-right" href="<?=base_url()?>settings/token">List</a>
               </div>
               <div><?php //echo validation_errors(); ?></div>
               <?php if($this->session->flashdata('success')):?>
                  <div class="alert alert-success">
                     <a class="close" data-dismiss="alert">&times;</a>
                     <?php echo $this->session->flashdata('success');;?>
                  </div>
               <?php endif; ?>
               <?php if($this->session->flashdata('warning')):?>
                  <div class="alert alert-warning">
                     <a class="close" data-dismiss="alert">&times;</a>
                     <?php echo $this->session->flashdata('warning');;?>
                  </div>
               <?php endif; ?>
               <?php 
                  $attributes = array('id' => '');
                  echo form_open_multipart(uri_string(), $attributes);
               ?>  
               <div class="card-body">
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label>Token No.</label>
                           <div><?php echo form_error('token_no'); ?></div>
                           <input type="text" name="token_no" value="<?=set_value('token_no', $info->token_no)?>" class="form-control form-control-sm">
                        </div>
                     </div>

                     <div class="col-md-6">
                        <div class="form-group">
                           <label>Status</label>
                           <div><?php echo form_error('status'); ?></div>
                           <select name="status" class="form-control form-control-sm">
                              <option value="0" <?= $info->status==0?'selected':''?> > Active </option>
                              <option value="1" <?= $info->status==1?'selected':''?> > Inactive </option>
                           </select>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="card-footer">
                  <?php echo form_submit('submit', 'Update', 'class="btn btn-primary float-right"'); ?>
               </div>
               <?php echo form_close();?>
            </div>
         </div>
      </div>
</div><!-- /.container-fluid -->
</section>