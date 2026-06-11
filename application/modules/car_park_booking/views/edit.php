<section class="content-header">
   <div class="container-fluid">
      <div class="row mb-2">
         <div class="col-sm-6"> <h1><?=$meta_title?></h1> </div>
         <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
               <li class="breadcrumb-item"><a href="<?=base_url()?>">Home</a></li>
               <li class="breadcrumb-item active"><?=$module_title?></li>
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
                  <h3 class="card-title"><?=$meta_title?> Form</h3>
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
                  echo form_open_multipart("car_park_booking/edit/".$info->id, $attributes);?>
               <div class="card-body">
                  <div class="row">
                     <div class="col-md-4">
                        <div class="form-group">
                           <label>Park Status</label>
                           <?php echo form_error('parking_rate_id');
                           $more_attr = 'class="form-control form-control-sm" id="parking_rate_id" onchange="amount_cal()"';
                           echo form_dropdown('parking_rate_id', $parking_rate_id, set_value('parking_rate_id', $parking_rate_id_data), $more_attr);
                           ?> 
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           <label>Car</label>
                           <?php echo form_error('car');
                           $more_attr = 'class="form-control form-control-sm" id="car"';
                           echo form_dropdown('car', $cars, set_value('car', $info->car), $more_attr);
                           ?> 
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           <label>Check In (Date/Time)</label>
                           <div><?php echo form_error('check_in_datetime'); ?></div>
                           <input type="text" name="check_in_datetime" id="check_in_datetime" value="<?=set_value('check_in_datetime', date('Y-m-d h:i A',strtotime($info->check_in_datetime)))?>" class="datepicker form-control form-control-sm" onchange="amount_cal()">
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           <label>Check Out (Date/Time)</label>
                           <div><?php echo form_error('check_out_datetime'); ?></div>
                           <input type="text" name="check_out_datetime" id="check_out_datetime" value="<?=set_value('check_out_datetime' , date('Y-m-d h:i A',strtotime($info->check_out_datetime)))?>" class="datepicker form-control form-control-sm" onchange="amount_cal()">
                        </div>
                     </div>

                     <div class="col-md-4">
                        <div class="form-group">
                           <label>Booking Quantity</label>
                           <div><?php echo form_error('unit_qty'); ?></div>
                           <input type="number" name="unit_qty" readonly="readonly" id="unit_qty" value="<?=set_value('unit_qty',$info->unit_qty)?>" class="form-control form-control-sm">
                        </div>
                     </div> 
                     <div class="col-md-4">
                        <div class="form-group">
                           <label>Payment Amount</label>
                           <div><?php echo form_error('amount'); ?></div>
                           <input type="number" readonly="readonly" name="amount" id="amount" value="<?=set_value('amount', $info->amount)?>" class="form-control form-control-sm">
                        </div>
                     </div>   
                  </div>
               </div>
               
               <div class="card-footer">
                  <?php echo form_submit('submit', 'Book', 'class="btn btn-primary float-right"'); ?>
               </div>
               <?php echo form_close();?>
            </div>
         </div>
      </div>
</div><!-- /.container-fluid -->
</section>

<script>
   function datefunc(){
      $('.datepicker').daterangepicker({
         singleDatePicker: true,
         timePicker: true,
         locale: {
            format: 'YYYY-MM-DD hh:mm A'
         },
      });
   }

   $(function () {
      datefunc();
   })
</script>
