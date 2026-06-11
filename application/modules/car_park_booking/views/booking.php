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
                  <!-- <a class="btn btn-primary btn-sm float-right" href="<?=base_url('settings/sub_register_office')?>">Sub Register Office List</a> -->
               </div>
               <div><?php //echo validation_errors(); ?></div>
               <?php if($this->session->flashdata('success')):?>
                  <div class="alert alert-success">
                     <a class="close" data-dismiss="alert">&times;</a>
                     <?php echo $this->session->flashdata('success');?>
                  </div>
               <?php endif; ?>

               <?php
                  // $attributes = array('id' => '','target'=>"_blank");
                  $attributes = array('id' => '','onsubmit'=>'return bookingSubmitForm();');
                  echo form_open_multipart("car_park_booking/booking", $attributes);?>
               <div class="card-body">
                  <div class="row">
                     <div class="col-8">
                        <div class="row">
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label>Park Status</label>
                                 <?php echo form_error('parking_rate_id');
                                 $more_attr = 'class="form-control form-control-sm" required id="parking_rate_id"';
                                 echo form_dropdown('parking_rate_id', $parking_rate_id, set_value('parking_rate_id'), $more_attr);
                                 ?> 
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label>Car</label>
                                 <?php echo form_error('car');
                                 $more_attr = 'class="form-control form-control-sm" required id="car"';
                                 echo form_dropdown('car', $cars, set_value('car'), $more_attr);
                                 ?> 
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label>Check In (Date/Time)</label>
                                 <div><?php echo form_error('check_in_datetime'); ?></div>
                                 <input type="text" name="check_in_datetime" id="check_in_datetime" value="<?=set_value('check_in_datetime',date('Y-m-d 08:00'))?>" onchange="amount_cal()" class="datepicker form-control form-control-sm">
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label>Check Out (Date/Time)</label>
                                 <div><?php echo form_error('check_out_datetime'); ?></div>
                                 <input type="text" name="check_out_datetime" id="check_out_datetime" value="<?=set_value('check_out_datetime',date('Y-m-d 17:00'))?>" onchange="amount_cal()" class="datepicker form-control form-control-sm">
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label>Booking Quantity</label>
                                 <div><?php echo form_error('unit_qty'); ?></div>
                                 <input type="number" readonly="readonly" name="unit_qty" id="unit_qty" value="<?=set_value('unit_qty')?>" class="form-control form-control-sm">
                              </div>
                           </div> 
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label>Payment Amount</label>
                                 <div><?php echo form_error('amount'); ?></div>
                                 <input type="number" readonly="readonly" name="amount" id="amount" value="<?=set_value('amount')?>" class="form-control form-control-sm">
                              </div>
                           </div>   
                        </div>
                     </div>
                     <div class="col-4">
                        <div class="row conditionBoxNone">
                           <div class="col-12 bg-yellow" style="border-radius: 10px; border: solid 2px #000;">
                              <div class="form-group">
                                 <label style="text-decoration: underline;">Conditions of use for selected package</label>
                                 <p class="packageCondition"></p>
                              </div>
                           </div>
                        </div>   
                     </div>   
                  </div>
               </div>
               
               <div class="card-footer">
                  <?php echo form_submit('submit', 'Book', 'class="btn btn-primary float-right" id="booking_submit"'); ?>
               </div>
               <?php echo form_close();?>
            </div>
         </div>
      </div>
</div><!-- /.container-fluid -->
</section>

<script>
   function datefunc(min='',max=''){
      $('.datepicker').daterangepicker({
         singleDatePicker: true,
         timePicker: true,
         locale: {
            format: 'YYYY-MM-DD hh:mm A'
         },
         minDate: min,
         maxDate: max
      });

   }

   $(function () {
      datefunc();
   })
</script>
