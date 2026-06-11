<section class="content-header">
   <div class="container-fluid">
      <div class="row mb-2">
         <div class="col-sm-6">
            <h1><?=$meta_title?></h1>
         </div>
         <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
               <li class="breadcrumb-item"><a href="<?=base_url('dashboard')?>">Home</a></li>
               <li class="breadcrumb-item active"><?=$module_title?></li>
               <li class="breadcrumb-item active"><?=$meta_title?></li>
            </ol>
         </div>
      </div>
   </div> <!-- /.container-fluid -->
</section>
<style type="text/css">
   #khajnaDiv th{padding: 5px; font-weight: bold; color: black; border-color: #ccc;}
   #khajnaDiv td{padding: 5px;border-color: #ccc;}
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

               <?php 
               $attributes = array('id' => 'validateForm');
               echo form_open_multipart("property/property_add", $attributes); ?>
               <div class="card-body">

                  <fieldset class="col-md-12">      
                     <legend>Basic Information</legend>
                     <div class="row row-form">
                        <div class="col-4">
                           <div class="form-group">
                              <label>UPI <span class="required">*</span></label>
                              <input type="text" name="upi" class="form-control form-control-sm">
                           </div>
                        </div>
                     </div>
                  </fieldset> 

                  <fieldset class="col-md-12">      
                     <legend>Upload Document</legend>
                     <!-- <h5 class="semi-bold">Ownership List</h5> -->
                     <table width="100%" border="1" id="khajnaDiv">
                        <tbody>
                           <tr>
                              <th width="50" align="center">SI No</th>
                              <th>Upload Name</th>
                              <th>File</th>
                           </tr>
                           <tr>
                              <td align="center">1.</td>
                              <td>Tile Deed</td>
                              <td>
                                 <input type="file" name="file" id="file" class="form-control form-control-sm float-left" style="width: 80%;"> <button id="upload" class="float-right">Upload</button>
                                 <div class="clearfix"></div>
                                 <div id="msg"></div>

                                <!--  <div class="progress" style="display:none;">
                                   <div class="progress-bar bg-primary progress-bar-striped" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%;">

                                   </div>
                                </div> -->

                                <div id="uploaded_image"></div>
                                <div class="progress progress-sm active" style="display:none;">
                                 <div class="progress-bar bg-success progress-bar-striped" role="progressbar"
                                      aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width: 20%">
                                   <span class="sr-only">20% Complete</span>
                                 </div>
                               </div>



                                 <!-- <div class="progress">
                                    <div class="progress-bar bg-primary progress-bar-striped" role="progressbar"
                                    aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 40%">
                                    <span class="sr-only">40% Complete (success)</span>
                                 </div>
                              </div> -->

                           </td>
                        </tr>
                        <tr>
                           <td align="center">2.</td>
                           <td>Baya Deed</td>
                           <td>
                              <input type="file" name="baya_deed_file" class="form-control form-control-sm">
                           </td>
                        </tr>
                        <tr>
                           <td align="center">3.</td>
                           <td>C.S</td>
                           <td>
                              <input type="file" name="cs_file" class="form-control form-control-sm">
                           </td>
                        </tr>

                        <tr>
                           <td align="center">4.</td>
                           <td>S.A</td>
                           <td>
                              <input type="file" name="sa_file" class="form-control form-control-sm">
                           </td>
                        </tr>

                        <tr>
                           <td align="center">5.</td>
                           <td>R.S</td>
                           <td>
                              <input type="file" name="rs_file" class="form-control form-control-sm">
                           </td>
                        </tr>

                        <tr>
                           <td align="center">6.</td>
                           <td>B.S</td>
                           <td>
                              <input type="file" name="bs_file" class="form-control form-control-sm">
                           </td>
                        </tr>

                        <tr>
                           <td align="center">7.</td>
                           <td>Mutation</td>
                           <td>
                              <input type="file" name="mutation_file" class="form-control form-control-sm">
                           </td>
                        </tr>
                        <tr>
                           <td align="center">8.</td>
                           <td>Duplicate Carbon Receipt(DCR)</td>
                           <td>
                              <input type="file" name="dcr_file" class="form-control form-control-sm">
                           </td>
                        </tr>
                        <tr>
                           <td align="center">9.</td>
                           <td>Halafnama</td>
                           <td>
                              <input type="file" name="halafnama_file" class="form-control form-control-sm">
                           </td>
                        </tr>

                        <tr>
                           <td align="center">10.</td>
                           <td>Aam Muktarnama</td>
                           <td>
                              <input type="file" name="aam_muktarnama_file" class="form-control form-control-sm">
                           </td>
                        </tr>
                     </tbody></table>
                  </fieldset>

               </div> <!-- /.card-body -->

               <div class="card-footer">
                  <?php echo form_submit('submit', 'Save', 'class="btn btn-primary float-right"'); ?>
               </div>
               <?php echo form_close(); ?>
            </div> <!-- /.card -->

         </div> 
      </div> <!-- /.row -->

   </div> <!-- /.container-fluid -->
</section>

<script>

   // validate property form on keyup and submit
   $("#validateForm").validate({
      rules: {
         upi: { required: true, minlength: 2 }
      }
   });

   $(document).ready(function (e) {
      $('#upload').on('click', function () {

         var file_data = $('#file').prop('files')[0];
         var form_data = new FormData();
         form_data.append('file', file_data);         

         $.ajax({
            type: 'post',
            url: 'http://localhost/beximco-lms/property/upload_file', // point to server-side controller method
            dataType: 'text', // what to expect back from the server
            cache: false,
            contentType: false,
            processData: false,
            data: form_data,
            beforeSend:function(){
               $('#uploaded_image').html("<span class='text-success'>File Uploading...</span>");
            },
            success: function (response) {
               // console.log(response);
               $('#uploaded_image').hide();
               $('.progress').show();
               $('#msg').html(response); // display success response from the server
            },
            error: function (response) {
               // $('.progress').hide();
               $('#msg').html(response); // display error response from the server
            },
            xhr: function() {
               var xhr = new window.XMLHttpRequest();
               xhr.upload.addEventListener("progress", function(evt) {
                  if (evt.lengthComputable) {
                     var percentComplete = evt.loaded / evt.total;
                     percentComplete = parseInt(percentComplete * 100);
                     $('.progress-bar').css('width',percentComplete+"%");
                     $('.progress-bar').html(percentComplete+"%");
                     if (percentComplete === 100) {

                     }
                  }
               }, false);
               return xhr;
            }

         });
      });
   });




   $(function () {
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

      //Bootstrap Duallistbox
      // $('.duallistbox').bootstrapDualListbox()

      // //Colorpicker
      // $('.my-colorpicker1').colorpicker()
      // //color picker with addon
      // $('.my-colorpicker2').colorpicker()

      // $('.my-colorpicker2').on('colorpickerChange', function(event) {
      //   $('.my-colorpicker2 .fa-square').css('color', event.color.toString());
      // });
   })
</script>
