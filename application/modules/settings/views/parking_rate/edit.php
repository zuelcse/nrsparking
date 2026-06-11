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
                  <a class="btn btn-primary btn-sm float-right" href="<?=base_url()?>settings/parking_rate">List</a>
               </div>
               <div><?php //echo validation_errors(); ?></div>
               <?php if($this->session->flashdata('success')):?>
                  <div class="alert alert-success">
                     <a class="close" data-dismiss="alert">&times;</a>
                     <?php echo $this->session->flashdata('success');;?>
                  </div>
               <?php endif; ?>
               <?php 
                  $attributes = array('id' => '');
                  echo form_open_multipart(uri_string(), $attributes);
               ?>  
               <div class="card-body">
                  <div class="row">
                     <div class="col-md-4">
                        <div class="form-group">
                           <label>Parking Title</label>
                           <div><?php echo form_error('title'); ?></div>
                           <input type="text" name="title" value="<?=set_value('title', $info->title)?>" class="form-control form-control-sm">
                        </div>
                     </div>

                     <div class="col-md-4">
                        <div class="form-group">
                           <label>Parking Rate (AUD)</label>
                           <div><?php echo form_error('rate'); ?></div>
                           <input type="number" name="rate" value="<?=set_value('rate', $info->rate)?>" class="form-control form-control-sm">
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           <label>Condition</label>
                           <div><?php echo form_error('note'); ?></div>
                           <input type="text" name="note" value="<?=set_value('note', $info->note)?>" class="form-control form-control-sm">
                        </div>
                     </div>
                  </div>
               </div>
               <div class="card-footer">
                     <?php echo form_submit('submit', 'Save Update', 'class="btn btn-primary float-right"'); ?>
               </div>
               <?php echo form_close();?>
            </div>
         </div>
      </div>
</div><!-- /.container-fluid -->
</section>