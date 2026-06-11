<section class="content-header">
   <div class="container-fluid">
      <div class="row mb-2">
         <div class="col-sm-6">
            <h1><?=$meta_title?></h1>
         </div>
         <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
               <li class="breadcrumb-item"><a href="<?=base_url()?>">Home</a></li>
               <li class="breadcrumb-item active"><?=$module_title?></li>
               <!-- <li class="breadcrumb-item active"><?=$meta_title?></li> -->
            </ol>
         </div>
      </div>
   </div> <!-- /.container-fluid -->
</section>

<style type="text/css">
   #ownerDiv th{padding: 5px; font-weight: bold; color: black;  border-color: #ccc;}
   #ownerDiv td{padding: 5px;}
   /*#memberDiv th{padding: 5px; font-weight: bold; color: black;}
   #memberDiv td{padding: 5px;}*/
   
   #khajnaDegDiv th{padding: 5px; font-weight: bold; color: black;  border-color: #ccc;}
   #khajnaDegDiv td{padding: 5px;border-color: #ccc;}

   #khajnaDiv th{padding: 5px; font-weight: bold; color: black; border-color: #ccc;}
   #khajnaDiv td{padding: 5px;border-color: #ccc;}
   
   .error{color: red; font-size: 14px; font-weight: normal; margin-bottom: 0; }
</style>

<section class="content">
   <div class="container-fluid">
      <div class="row">
         <div class="col-md-12">
            <div class="card card-success">
               <div class="card-header">
                  <h3 class="card-title"><?=$meta_title?></h3>
               </div>

               <div><?php echo validation_errors(); ?></div>
               <?php if($this->session->flashdata('success')):?>
                  <div class="alert alert-success">
                     <a class="close" data-dismiss="alert">&times;</a>
                     <?php echo $this->session->flashdata('success');;?>
                  </div>
               <?php endif; ?>
            <!-- <form id="report_form" method="post" onsubmit="return false;"> -->
              <?php 
                $attributes = array('id' => 'validate', 'target'=>'_blank');
                echo form_open_multipart("report/filtering_report_result", $attributes);?> 
               <div class="card-body">

                  <fieldset class="col-md-12">      
                     <legend style="font-size:16px;">Filter Information</legend>
                     <div class="row row-form">
                        <div class="col-sm-6 col-md-4">
                           <div class="form-group">
                              <label>Packages</label>
                              <?php echo form_error('pkgs_id');
                              $more_attr = 'class="form-control form-control-sm" ';
                              echo form_dropdown('pkgs_id', $pkgs, set_value('pkgs_id'), $more_attr);
                              ?>               
                           </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                           <div class="form-group">
                              <label>Users</label>
                              <?php echo form_error('user_id');
                              $more_attr = 'class="form-control form-control-sm" ';
                              echo form_dropdown('user_id', $users, set_value('user_id'), $more_attr);
                              ?>               
                           </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                           <div class="form-group">
                              <label>Car number</label>
                              <?php echo form_error('car_number');
                              $more_attr = 'class="form-control form-control-sm" ';
                              echo form_dropdown('car_number', $cars, set_value('car_number'), $more_attr);
                              ?>               
                           </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                           <div class="form-group">
                              <label>Tokens</label>
                              <?php echo form_error('token_id');
                              $more_attr = 'class="form-control form-control-sm" ';
                              echo form_dropdown('token_id', $tokens, set_value('token_id'), $more_attr);
                              ?>               
                           </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                           <div class="form-group">
                              <label>From Date </label>
                              <input type="text" name="from_date" class="datepicker form-control form-control-sm">
                           </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                           <div class="form-group">
                              <label>To Date </label>
                              <input type="text" name="to_date" class="datepicker form-control form-control-sm">
                           </div>
                        </div>
                     </div>
                  </fieldset> 

                  <fieldset class="col-md-12">      
                     <legend style="font-size:16px;">Reports</legend>
                     <div class="row row-form">
                        <div class="col-3">
                           <button type="submit" id="booking_status" name="reportview" class="form-group form-control btn btn-info" value="booking_status">Booking Status</button>
                        </div>
                        <div class="col-3">
                           <button type="submit" id="booking_list" name="reportview" class="form-group form-control btn btn-info" value="booking_list">Booking List (PDF)</button>
                        </div>
                        <div class="col-3">
                           <button type="submit" id="filled_now" name="reportview" class="form-group form-control btn btn-info" value="filled_now">Filled Now</button>
                        </div>
                        <div class="col-3">
                           <button type="submit" id="booking_list_excel" name="reportview" class="form-group form-control btn btn-info" value="booking_list_excel">Booking List (Excel)</button>
                        </div>
                        <div class="col-3">
                           <button type="submit" id="user_vehicles" name="reportview" class="form-group form-control btn btn-info" value="user_vehicles">User List with Vehicles </button>
                        </div>
                        <!-- 
                        <div class="col-3">
                           <button type="submit" id="ownership_report" name="reportview" class="form-group form-control btn btn-info" value="ownership_report">Ownership Report </button>
                        </div>
                        <div class="col-3">
                           <button type="submit" id="property_summary_type" name="reportview" class="form-group form-control btn btn-info" value="property_summary_type">Summary (Type Wise)</button>
                        </div> -->
                        <!-- <div class="col-3">
                           <button type="submit" id="property_summary_status" name="reportview" class="form-group form-control btn btn-info" value="property_summary_status">Summary (Status Wise)</button>
                        </div> -->
                        <!-- <div class="col-3">
                           <button type="submit" id="property_details_deed" name="reportview" class="form-group form-control btn btn-info" value="property_details_deed">Property Details (Deed)</button>
                        </div> -->
                        <!-- <div class="col-3">
                           <button type="submit" id="property_details_upi" name="reportview" class="form-group form-control btn btn-info" value="property_details_upi">Property Details (UPI)</button>
                        </div> -->
                        <!-- <div class="col-3">
                           <button type="submit" id="document_location_original" name="reportview" class="form-group form-control btn btn-info" value="document_location_original">Document Location (Original)</button>
                        </div>
                        <div class="col-3">
                           <button type="submit" id="document_location_copy" name="reportview" class="form-group form-control btn btn-info" value="document_location_copy">Document Location (Copy)</button>
                        </div>
                        <div class="col-3">
                           <button type="submit" id="document_location_details" name="reportview" class="form-group form-control btn btn-info" value="document_location_details">Document Location (Details)</button>
                        </div>
                        <div class="col-3">
                           <button type="submit" id="document_status_missing" name="reportview" class="form-group form-control btn btn-info" value="document_status_missing">Document Status (Missing)</button>
                        </div>
                        <div class="col-3">
                           <button type="submit" id="sales_report" name="reportview" class="form-group form-control btn btn-info" value="sales_report">Sales Report</button>
                        </div> -->
                     </div>
                  </fieldset>
               </div>
               <?php echo form_close(); ?>
            <!-- </form> -->
            </div> <!-- /.card -->
         </div> 
      </div> <!-- /.row -->
   </div> <!-- /.container-fluid -->
</section>

<script>
   $('#ownership_report').click(function(){
      if($('#owner_data_id').val() == ''){
         alert('Please select Owner.');
         return false;
      }
   })
   // $('#property_details_deed').click(function(){
   //    if($('#deed_no').val() == ''){
   //       alert('Please Enrty The Deed No.');
   //       return false;
   //    }
   // })
   // $('#property_details_upi').click(function(){
   //    if($('#upi_no').val() == ''){
   //       alert('Please Enrty The UPI No.');
   //       return false;
   //    }
   // })
   $('#document_status_missing').click(function(){
      if($('#doc_id').val() == ''){
         alert('Please Select The Document.');
         return false;
      }
   })
   $('#document_location_original').click(function(){
      if($('#archive_center_id').val() == '' && $('#bank_id').val() == ''){
         alert('Please Select Bank or Archive Center (Any one)');
         return false;
      }else if($('#archive_center_id').val() != '' && $('#bank_id').val() != ''){
         alert('Please Select Bank or Archive Center (Any one)');
         return false;
      }
   })
   $('#document_location_copy').click(function(){
      if($('#archive_center_id').val() == '' && $('#bank_id').val() == ''){
         alert('Please Select Bank or Archive Center (Any one)');
         return false;
      }else if($('#archive_center_id').val() != '' && $('#bank_id').val() != ''){
         alert('Please Select Bank or Archive Center (Any one)');
         return false;
      }
   })
  // $('#project_wise_report').click(function(){
  //   var project_id = $("#project_id").val();
  //   if (project_id == '') { alert('Please Select The Project !'); return; }

  //   // $(".clearfix").dialog("open");
  //   $.ajax({
  //     type: "POST",
  //     url: "<?= base_url()?>index.php/report/project_wise_report",
  //     data: $('#report_form').serialize(),
  //     success: function (resp) {
  //       // $(".clearfix").dialog("close");
  //       report = window.open('', '_blank', 'menubar=1,resizable=1,scrollbars=1,width=1600,height=800');
  //       report.document.write(resp);
  //       report.stop();
  //     }
  //   });
  // })

   // validate property form on keyup and submit
   $("#validateForm").validate({
      rules: {
         upi: { required: true, minlength: 2 },
         project_id: { required: true }
      },
      messages: {
         upi: "Please enter your UPI number",
         project_id: "Please select project"
      }
   });
   
   function datefunc(){
      $('.datepicker').daterangepicker({
         singleDatePicker: true,
         locale: {
            format: 'YYYY-MM-DD'
         },
         showDropdowns: true,
         minYear: 1901,
         maxYear: parseInt(moment().format('YYYY'),10)
      });
   }

   function originalDocumentLocationFunc(){
      $('#original_bank').hide(); 
      $('#original_archive').hide();

      $('#original_document_location').change(function(){
       if($('#original_document_location').val() == 1) {
         $('#original_bank').show(); 
         $('#original_archive').hide();
      } else {
         $('#original_bank').hide(); 
         $('#original_archive').show(); 
      } 
   });
   }

   function copyDocumentLocationFunc(){
      $('#copy_bank').hide(); 
      $('#copy_archive').hide();

      $('#copy_document_location').change(function(){
       if($('#copy_document_location').val() == 1) {
         $('#copy_bank').show(); 
         $('#copy_archive').hide();
      } else {
         $('#copy_bank').hide(); 
         $('#copy_archive').show(); 
      } 
   });
   }


   $(function () {
      datefunc();
      originalDocumentLocationFunc();
      copyDocumentLocationFunc();

      //Initialize Select2 Elements
      $('.select2').select2()

      //Datemask dd/mm/yyyy
      // $('#datemask').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' })
      //Datemask2 mm/dd/yyyy
      // $('#datemask2').inputmask('mm/dd/yyyy', { 'placeholder': 'mm/dd/yyyy' })
      //Money Euro
      // $('[data-mask]').inputmask()

      

      //Date range picker
      $('#reservation').daterangepicker()
      //Date range picker with time picker
      $('#reservationtime').daterangepicker({
         timePicker: true,
         timePickerIncrement: 30,
         locale: {
            format: 'MM/DD/YYYY hh:mm A'
         }
      })

      //Date range as a button
      $('#daterange-btn').daterangepicker(
      {
         ranges   : {
            'Today'       : [moment(), moment()],
            'Yesterday'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days' : [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month'  : [moment().startOf('month'), moment().endOf('month')],
            'Last Month'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
         },
         startDate: moment().subtract(29, 'days'),
         endDate  : moment()
      },
      function (start, end) {
         $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
      }
      )

      //Timepicker
      $('#timepicker').datetimepicker({
         format: 'LT'
      })
   })
</script>
