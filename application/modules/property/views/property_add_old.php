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
<?php
$owner_data = '';
foreach ($owners as $key => $value) {
   $owner_data .= '<option value="'.$key.'">'.$value.'</option>';
}

$year_data = '<option value="">-Select-</option>';
for ($i = date('Y'); $i >= 1971; $i--) {
   $year_data .= '<option value="' . $i . '">' . $i . '</option>';
}
?>

<section class="content">

   <div class="container-fluid">
      <div class="row justify-content-center">
         <div class="col-12 col-md-12 col-lg-12 text-center p-0 mb-2">
            <div class="card px-0 pt-4 pb-0 mt-0 mb-3">
               <form id="msform">
                  <!-- progressbar -->
                  <ul id="progressbar" class="col-12">
                     <li class="active" id="account"><strong>Basic Information</strong></li>
                     <li id="personal"><strong>Khajna, Dag</strong></li>
                     <li id="payment"><strong>Upload Docs</strong></li>
                     <li id="confirm"><strong>Finish</strong></li>
                  </ul>
                  <div class="progress" style="margin: 20px;">
                     <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuemin="0" aria-valuemax="100"></div>
                  </div> 

                  <!-- fieldsets step 1 -->
                  <fieldset>
                     <div class="form-card">
                        <div class="row">
                           <div class="col-7">
                              <h2 class="fs-title">Basic Property Information:</h2>
                           </div>
                           <div class="col-5">
                              <h2 class="steps">Step 1 - 4</h2>
                           </div>
                        </div> 

                        <div class="row row-form">
                           <div class="col-4">
                              <div class="form-group">
                                 <label>UPI <span class="required">*</span></label>
                                 <input type="text" name="upi" class="form-control form-control-sm">
                              </div>
                           </div>
                           <div class="col-4">
                              <div class="form-group">
                                 <label>Project Name</label>
                                 <?php echo form_error('project_id');
                                 $more_attr = 'class="form-control form-control-sm" ';
                                 echo form_dropdown('project_id', $project_name, set_value('project_id'), $more_attr);
                                 ?>               
                              </div>
                           </div>

                           <div class="col-4">
                              <div class="form-group">
                                 <label>Property Type</label>
                                 <?php echo form_error('property_type_id');
                                 $more_attr = 'class="form-control form-control-sm" ';
                                 echo form_dropdown('property_type_id', $property_type, set_value('property_type_id'), $more_attr);
                                 ?>               
                              </div>
                           </div>
                        </div>

                        <div class="row row-form">
                           <div class="col-4">
                              <div class="form-group">
                                 <label>Property Status</label>
                                 <?php echo form_error('property_status_id');
                                 $more_attr = 'class="form-control form-control-sm" ';
                                 echo form_dropdown('property_status_id', $property_status, set_value('property_status_id'), $more_attr);
                                 ?>               
                              </div>
                           </div>
                           <div class="col-4">
                              <div class="form-group">
                                 <label>Deed No <span class="required">*</span></label>
                                 <input type="text" name="deed_no" class="form-control form-control-sm">
                              </div>
                           </div>
                           <div class="col-4">
                              <div class="form-group">
                                 <label>Deed Date <span class="required">*</span></label>
                                 <input type="text" name="deed_date" class="datepicker form-control form-control-sm">
                              </div>
                           </div>
                        </div>

                        <div class="row row-form">
                           <div class="col-4">
                              <div class="form-group">
                                 <label class="form-label">Division</label>
                                 <?php echo form_error('division_id');
                                 $more_attr = 'class="form-control form-control-sm" id="division"';
                                 echo form_dropdown('division_id', $divisions, set_value('division_id'), $more_attr);
                                 ?>    
                              </div>
                           </div>
                           <div class="col-4">
                              <div class="form-group">
                                 <label class="form-label">District</label>
                                 <div><?php echo form_error('district_id'); ?></div>
                                 <select name="district_id" id="district" class="distirict_val form-control form-control-sm">
                                    <option>--Select One--</option>                                 
                                 </select>
                              </div>
                           </div>
                           <div class="col-4">
                              <div class="form-group">
                                 <label class="form-label">Police Station</label>
                                 <div><?php echo form_error('upazila_id'); ?></div>
                                 <select name="upazila_id" id="upazila" class="upazila_thana_val form-control form-control-sm">
                                    <option>--Select One--</option>
                                 </select>
                              </div>
                           </div>
                        </div>

                        <div class="row row-form">
                           <div class="col-4">
                              <div class="form-group">
                                 <label>Sub Reg Office</label>
                                 <?php echo form_error('sub_reg_id');
                                 // $more_attr = 'class="form-control form-control-sm" ';
                                 // echo form_dropdown('sub_reg_id', $sub_reg_office, set_value('sub_reg_id'), $more_attr);
                                 ?>       
                                 <select name="upazila_id" id="upazila" class="upazila_thana_val form-control form-control-sm">
                                    <option>--Select One--</option>
                                 </select>        
                              </div>
                           </div>
                           <div class="col-4">
                              <div class="form-group">
                                 <label>Mouza</label>
                                 <?php echo form_error('mouja_id');
                                 $more_attr = 'class="form-control form-control-sm" ';
                                 echo form_dropdown('mouja_id', $mouza, set_value('mouja_id'), $more_attr);
                                 ?>               
                              </div>
                           </div>
                        </div>

                        <h5 class="semi-bold">Ownership List</h5>
                        <table width="100%" border="1" id="ownerDiv">                           
                           <tr>
                              <th width="30%">Owner Name</th>
                              <th width="20%">Ownership (%)</th>
                              <th width="35%">Note</th>
                              <th width="10%"> <a href="javascript:void(0);" id="addRow" class="btn btn-block btn-success btn-sm"> <i class="fa fa-plus-circle"></i> Add More</a> </th>
                           </tr>
                           <tr></tr>
                        </table>
                        <!-- </fieldset> -->

                     </div> 
                     <input type="button" name="next" class="next action-button" value="Next" />
                  </fieldset>
                  <!-- /fieldsets step 1 -->

                  <!-- fieldsets step 2 -->
                  <fieldset>
                     <div class="form-card">
                        <div class="row">
                           <div class="col-7">
                              <h2 class="fs-title">Khajna, Dag and Document Location:</h2>
                           </div>
                           <div class="col-5">
                              <h2 class="steps">Step 2 - 4</h2>
                           </div>
                        </div> 
                        
                        <h5 class="semi-bold">Khajna and Dag No</h5>
                        <table width="100%" border="1" id="khajnaDegDiv">
                           <tr>
                              <th colspan="4" class="text-center">Khatian</th>
                              <th colspan="4" class="text-center">Dag</th>
                              <th class="text-center">Mutation</th>
                              <th class="text-center">Land Size</th>
                              <th width="11%"> <a href="javascript:void(0);" id="addKhajnaDag" class="btn btn-block btn-success btn-sm"> <i class="fa fa-plus-circle"></i> Add More</a> </th>
                           </tr>
                           <tr>
                              <th>CS</th>
                              <th>SA</th>
                              <th>RS</th>
                              <th>BS</th>
                              <th>CS</th>
                              <th>SA</th>
                              <th>RS</th>
                              <th>BS</th>
                              <th>Number</th>
                              <th>Decimal</th>
                              <th></th>
                           </tr>
                           <tr></tr>
                        </table>

                        <br>
                        <h5 class="semi-bold">Khajna Receipt</h5>
                        <table width="100%" border="1" id="khajnaDiv">
                           <tr>
                              <th width="10%">Receipt No.</th>
                              <th width="15%">Date</th>
                              <th width="15%">Amount</th>
                              <th width="10%">Khajna Year</th>
                              <th width="20%">Upload</th>
                              <th width="15%">Note</th>
                              <th width="10%"> <a href="javascript:void(0);" id="addKhajna" class="btn btn-block btn-success btn-sm"> <i class="fa fa-plus-circle"></i> Add More</a> </th>
                           </tr>
                           <tr></tr>
                        </table>

                        <br>
                        <h5 class="semi-bold">Document Location</h5>
                        <div class="row row-form">
                           <div class="col-4">
                              <div class="form-group">
                                 <label>Original Document Location</label>
                                 <select name="original_document_type" id="original_document_location" onchange="originalDocumentLocationFunc();"  class="form-control form-control-sm" style="width: 100%;">
                                    <option value=""> Select Document Location</option>
                                    <option value="1">Bank Location</option>
                                    <option value="2">Archive Location</option>
                                 </select>
                              </div>
                           </div>
                        </div>

                        <div class="row row-form" id="original_bank">
                           <div class="col-2">
                              <div class="form-group">
                                 <label style="border-bottom: 1px solid #c4c0c0">Select Bank</label>
                              </div>
                           </div>
                           <div class="col-5">
                              <div class="form-group">
                                 <label>Bank Name</label>
                                 <?php echo form_error('original_bank_id');
                                 $more_attr = 'class="form-control form-control-sm" ';
                                 echo form_dropdown('original_bank_id', $bank_name, set_value('original_bank_id'), $more_attr);
                                 ?>               
                              </div>
                           </div>
                           <div class="col-5">
                              <div class="form-group">
                                 <label>Branch Name</label>
                                 <?php echo form_error('original_bank_branch_id');
                                 $more_attr = 'class="form-control form-control-sm" ';
                                 echo form_dropdown('original_bank_branch_id', $branch_name, set_value('original_bank_branch_id'), $more_attr);
                                 ?>               
                              </div>
                           </div>
                        </div>

                        <div class="row row-form" id="original_archive">
                           <div class="col-2">
                              <div class="form-group">
                                 <label style="border-bottom: 1px solid #c4c0c0">Select Archieve</label>
                              </div>
                           </div>
                           <div class="col-4">
                              <div class="form-group">
                                 <label>Name</label>
                                 <input type="text" name="original_archive_name" class="form-control form-control-sm">
                              </div>
                           </div>
                           <div class="col-2">
                              <div class="form-group">
                                 <label>Rack</label>
                                 <?php echo form_error('original_archive_rack_id');
                                 $more_attr = 'class="form-control form-control-sm" ';
                                 echo form_dropdown('original_archive_rack_id', $rack_name, set_value('original_archive_rack_id'), $more_attr);
                                 ?>               
                              </div>
                           </div>
                           <div class="col-2">
                              <div class="form-group">
                                 <label>Shelf</label>
                                 <?php echo form_error('original_archive_shelf_id');
                                 $more_attr = 'class="form-control form-control-sm" ';
                                 echo form_dropdown('original_archive_shelf_id', $shelf_name, set_value('original_archive_shelf_id'), $more_attr);
                                 ?>               
                              </div>
                           </div>
                           
                           <div class="col-2">
                              <div class="form-group">
                                 <label>Box</label>
                                 <?php echo form_error('original_archive_box_id');
                                 $more_attr = 'class="form-control form-control-sm" ';
                                 echo form_dropdown('original_archive_box_id', $box_name, set_value('original_archive_box_id'), $more_attr);
                                 ?>               
                              </div>
                           </div>
                        </div>


                        <div class="row row-form">
                           <div class="col-4">
                              <div class="form-group">
                                 <label>Copy Document Location</label>
                                 <select name="copy_document_type" id="copy_document_location" onchange="copyDocumentLocationFunc();" class="form-control form-control-sm" style="width: 100%;">
                                    <option value=""> Select Document Location</option>
                                    <option value="1">Bank Location</option>
                                    <option value="2">Archive Location</option>
                                 </select>
                              </div>
                           </div>
                        </div>

                        <div class="row row-form" id="copy_bank">
                           <div class="col-2">
                              <div class="form-group">
                                 <label style="border-bottom: 1px solid #c4c0c0">Select Bank</label>
                              </div>
                           </div>
                           <div class="col-5">
                              <div class="form-group">
                                 <label>Bank Name</label>
                                 <?php echo form_error('copy_bank_id');
                                 $more_attr = 'class="form-control form-control-sm" ';
                                 echo form_dropdown('copy_bank_id', $bank_name, set_value('copy_bank_id'), $more_attr);
                                 ?>               
                              </div>
                           </div>

                           <div class="col-5">
                              <div class="form-group">
                                 <label>Branch Name</label>
                                 <?php echo form_error('copy_bank_branch_id');
                                 $more_attr = 'class="form-control form-control-sm" ';
                                 echo form_dropdown('copy_bank_branch_id', $branch_name, set_value('copy_bank_branch_id'), $more_attr);
                                 ?>               
                              </div>
                           </div>
                        </div>

                        <div class="row row-form" id="copy_archive">
                           <div class="col-2">
                              <div class="form-group">
                                 <label style="border-bottom: 1px solid #c4c0c0">Select Archieve</label>
                              </div>
                           </div>
                           <div class="col-4">
                              <div class="form-group">
                                 <label>Name</label>
                                 <input type="text" name="copy_archive_name" class="form-control form-control-sm">
                              </div>
                           </div>
                           <div class="col-2">
                              <div class="form-group">
                                 <label>Rack</label>
                                 <?php echo form_error('copy_archive_rack_id');
                                 $more_attr = 'class="form-control form-control-sm" ';
                                 echo form_dropdown('copy_archive_rack_id', $rack_name, set_value('copy_archive_rack_id'), $more_attr);
                                 ?>               
                              </div>
                           </div>
                           <div class="col-2">
                              <div class="form-group">
                                 <label>Shelf</label>
                                 <?php echo form_error('copy_archive_shelf_id');
                                 $more_attr = 'class="form-control form-control-sm" ';
                                 echo form_dropdown('copy_archive_shelf_id', $shelf_name, set_value('copy_archive_shelf_id'), $more_attr);
                                 ?>               
                              </div>
                           </div>
                           <div class="col-2">
                              <div class="form-group">
                                 <label>Box</label>
                                 <?php echo form_error('copy_archive_box_id');
                                 $more_attr = 'class="form-control form-control-sm" ';
                                 echo form_dropdown('copy_archive_box_id', $box_name, set_value('copy_archive_box_id'), $more_attr);
                                 ?>               
                              </div>
                           </div>
                        </div>

                     </div> 
                     <input type="button" name="next" class="next action-button" value="Next" /> 
                     <input type="button" name="previous" class="previous action-button-previous" value="Previous" />
                  </fieldset>
                  <!-- /fieldsets step 2 -->

                  <!-- fieldsets step 3 -->
                  <fieldset>
                     <div class="form-card">
                        <div class="row">
                           <div class="col-7">
                              <h2 class="fs-title">Upload Documents</h2>
                           </div>
                           <div class="col-5">
                              <h2 class="steps">Step 3 - 4</h2>
                           </div>
                        </div> 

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
                                    <input type="file" name="file_title" id="file_1" class="form-control form-control-sm float-left" style="width: 80%;"> 
                                    <button type="button" onclick="fileUploadAjax(1)" class="btn btn-success btn-sm float-right">Upload</button>

                                    <div class="clearfix"></div>
                                    <div id="msg1"></div>
                                    <div class="progress progress-sm" id="progress1" style="display:none;">
                                       <div class="progress-bar bg-success progress-bar-striped" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </td>
                              </tr>
                              <tr>
                                 <td align="center">2.</td>
                                 <td>Baya Deed</td>
                                 <td>
                                    <input type="file" name="file_title" id="file_2" class="form-control form-control-sm float-left" style="width: 80%;"> 
                                    <button type="button" onclick="fileUploadAjax(2)" class="btn btn-success btn-sm float-right">Upload</button>

                                    <div class="clearfix"></div>
                                    <div id="msg2"></div>
                                    <div class="progress progress-sm" id="progress2" style="display:none;">
                                       <div class="progress-bar bg-success progress-bar-striped" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </td>
                              </tr>
                              <tr>
                                 <td align="center">3.</td>
                                 <td>C.S</td>
                                 <td>
                                    <input type="file" name="file_title" id="file_3" class="form-control form-control-sm float-left" style="width: 80%;"> 
                                    <button type="button" onclick="fileUploadAjax(3)" class="btn btn-success btn-sm float-right">Upload</button>

                                    <div class="clearfix"></div>
                                    <div id="msg4"></div>
                                    <div class="progress progress-sm" id="progress3" style="display:none;">
                                       <div class="progress-bar bg-success progress-bar-striped" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </td>
                              </tr>

                              <tr>
                                 <td align="center">4.</td>
                                 <td>S.A</td>
                                 <td>
                                    <input type="file" name="file_title" id="file_4" class="form-control form-control-sm float-left" style="width: 80%;"> 
                                    <button type="button" onclick="fileUploadAjax(4)" class="btn btn-success btn-sm float-right">Upload</button>

                                    <div class="clearfix"></div>
                                    <div id="msg4"></div>
                                    <div class="progress progress-sm" id="progress4" style="display:none;">
                                       <div class="progress-bar bg-success progress-bar-striped" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </td>
                              </tr>

                              <tr>
                                 <td align="center">5.</td>
                                 <td>R.S</td>
                                 <td>
                                    <input type="file" name="file_title" id="file_5" class="form-control form-control-sm float-left" style="width: 80%;"> 
                                    <button type="button" onclick="fileUploadAjax(5)" class="btn btn-success btn-sm float-right">Upload</button>

                                    <div class="clearfix"></div>
                                    <div id="msg5"></div>
                                    <div class="progress progress-sm" id="progress5" style="display:none;">
                                       <div class="progress-bar bg-success progress-bar-striped" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </td>
                              </tr>

                              <tr>
                                 <td align="center">6.</td>
                                 <td>B.S</td>
                                 <td>
                                    <input type="file" name="file_title" id="file_6" class="form-control form-control-sm float-left" style="width: 80%;"> 
                                    <button type="button" onclick="fileUploadAjax(6)" class="btn btn-success btn-sm float-right">Upload</button>

                                    <div class="clearfix"></div>
                                    <div id="msg6"></div>
                                    <div class="progress progress-sm" id="progress6" style="display:none;">
                                       <div class="progress-bar bg-success progress-bar-striped" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </td>
                              </tr>
                              <tr>
                                 <td align="center">7.</td>
                                 <td>Mutation</td>
                                 <td>
                                    <input type="file" name="file_title" id="file_7" class="form-control form-control-sm float-left" style="width: 80%;"> 
                                    <button type="button" onclick="fileUploadAjax(7)" class="btn btn-success btn-sm float-right">Upload</button>

                                    <div class="clearfix"></div>
                                    <div id="msg7"></div>
                                    <div class="progress progress-sm" id="progress7" style="display:none;">
                                       <div class="progress-bar bg-success progress-bar-striped" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </td>
                              </tr>
                              <tr>
                                 <td align="center">8.</td>
                                 <td>Duplicate Carbon Receipt(DCR)</td>
                                 <td>
                                    <input type="file" name="file_title" id="file_8" class="form-control form-control-sm float-left" style="width: 80%;"> 
                                    <button type="button" onclick="fileUploadAjax(8)" class="btn btn-success btn-sm float-right">Upload</button>

                                    <div class="clearfix"></div>
                                    <div id="msg8"></div>
                                    <div class="progress progress-sm" id="progress8" style="display:none;">
                                       <div class="progress-bar bg-success progress-bar-striped" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </td>
                              </tr>
                              <tr>
                                 <td align="center">9.</td>
                                 <td>Halafnama</td>
                                 <td>
                                    <input type="file" name="file_title" id="file_9" class="form-control form-control-sm float-left" style="width: 80%;"> 
                                    <button type="button" onclick="fileUploadAjax(9)" class="btn btn-success btn-sm float-right">Upload</button>

                                    <div class="clearfix"></div>
                                    <div id="msg9"></div>
                                    <div class="progress progress-sm" id="progress9" style="display:none;">
                                       <div class="progress-bar bg-success progress-bar-striped" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </td>
                              </tr>
                              <tr>
                                 <td align="center">10.</td>
                                 <td>Aam Muktarnama</td>
                                 <td>
                                    <input type="file" name="file_title" id="file_10" class="form-control form-control-sm float-left" style="width: 80%;"> 
                                    <button type="button" onclick="fileUploadAjax(10)" class="btn btn-success btn-sm float-right">Upload</button>

                                    <div class="clearfix"></div>
                                    <div id="msg10"></div>
                                    <div class="progress progress-sm" id="progress10" style="display:none;">
                                       <div class="progress-bar bg-success progress-bar-striped" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </td>
                              </tr>
                              <tr>
                                 <td align="center">11.</td>
                                 <td>Other</td>
                                 <td>
                                    <input type="file" name="file_title" id="file_11" class="form-control form-control-sm float-left" style="width: 80%;"> 
                                    <button type="button" onclick="fileUploadAjax(11)" class="btn btn-success btn-sm float-right">Upload</button>

                                    <div class="clearfix"></div>
                                    <div id="msg11"></div>
                                    <div class="progress progress-sm" id="progress11" style="display:none;">
                                       <div class="progress-bar bg-success progress-bar-striped" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                 </td>
                              </tr>
                           </tbody>
                        </table>

                     </div> 
                     <input type="button" name="next" class="next action-button" value="Submit" /> 
                     <input type="button" name="previous" class="previous action-button-previous" value="Previous" />
                  </fieldset>
                  <!-- /fieldsets step 3 -->

                  <fieldset>
                     <div class="form-card">
                        <div class="row">
                           <div class="col-7">
                              <h2 class="fs-title">Finish:</h2>
                           </div>
                           <div class="col-5">
                              <h2 class="steps">Step 4 - 4</h2>
                           </div>
                        </div> 
                        <br><br>
                        <h2 class="purple-text text-center"><strong>SUCCESS !</strong></h2> <br>
                        <div class="row justify-content-center">
                           <div class="col-3"> <img src="https://i.imgur.com/GwStPmg.png" class="fit-image"> </div>
                        </div> 
                        <br><br>
                        <div class="row justify-content-center">
                           <div class="col-7 text-center">
                              <h5 class="purple-text text-center">You Have Successfully Signed Up</h5>
                           </div>
                        </div>
                     </div>
                  </fieldset>
               </form>
            </div>
         </div>
      </div>
   </div>

   <?php /*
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

            </div> <!-- /.card-body -->

            <div class="card-footer">
               <?php echo form_submit('submit', 'Save', 'class="btn btn-primary float-right"'); ?>
            </div>
            <?php echo form_close(); ?>
         </div> <!-- /.card -->

         </div> 
      </div> <!-- /.row -->
   </div> <!-- /.container-fluid -->
   */ ?>
</section>

<script>   

   $(document).ready(function(){

      var current_fs, next_fs, previous_fs; //fieldsets
      var opacity;
      var current = 1;
      var steps = $("fieldset").length;

      setProgressBar(current);

      $(".next").click(function(){

         // alert('ok');
         // $.ajax({
         //    type: 'post',
         //    url: hostname + 'property/save_ajax', // point to server-side controller method
         //    contentType: 'application/json',
         //    dataType: 'json', // what to expect back from the server
         //    cache: false,
         //    processData: false,
         //    data: form_data,
         //    success: function (response) {
         //       // console.log(response.data);         
         //       $('#msg'+id).html(response.data); // display success response from the server
         //       if(response.status){
         //          $('#progress'+id).show();
         //       }
         //    }
         // });

         current_fs = $(this).parent();
         next_fs = $(this).parent().next();

         //Add Class Active
         $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");

         //show the next fieldset
         next_fs.show();
         //hide the current fieldset with style
         current_fs.animate({opacity: 0}, {
            step: function(now) {
               // for making fielset appear animation
               opacity = 1 - now;

               current_fs.css({
                  'display': 'none',
                  'position': 'relative'
               });
               next_fs.css({'opacity': opacity});
            },
            duration: 500
         });
         setProgressBar(++current);
      });

      $(".previous").click(function(){
         current_fs = $(this).parent();
         previous_fs = $(this).parent().prev();

         //Remove class active
         $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");

         //show the previous fieldset
         previous_fs.show();

         //hide the current fieldset with style
         current_fs.animate({opacity: 0}, {
            step: function(now) {
               // for making fielset appear animation
               opacity = 1 - now;

               current_fs.css({
                  'display': 'none',
                  'position': 'relative'
               });
               previous_fs.css({'opacity': opacity});
            },
            duration: 500
         });
         setProgressBar(--current);
      });

      function setProgressBar(curStep){
         var percent = parseFloat(100 / steps) * curStep;
         percent = percent.toFixed();
         $(".progress-bar")
         .css("width",percent+"%")
      }

      $(".submit").click(function(){
         return false;
      })

   });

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


   // Ownership
   $("#addRow").click(function(e) {
      var items = '';
      items+= '<tr>';        
      items+= '<td><select name="owner_id[]" class="form-control form-control-sm"><?php echo $owner_data;?></select></td>';
      items+= '<td><input type="number" name="ownership[]" class="form-control form-control-sm"></td>';
      items+= '<td><input type="text" name="note[]" class="form-control form-control-sm"></td>';
      items+= '<td><a href="javascript:void(0);" class="btn btn-block btn-danger btn-sm" onclick="removeRow(this)"> <i class="fa fa-minus-circle"></i> Remove </a></td>';
      items+= '</tr>';
      
      $('#ownerDiv tr:last').after(items);
   });

   function removeRow(id){ 
      $(id).closest("tr").remove();
   }   

   // Khajna and Dag No
   $("#addKhajnaDag").click(function(e) {
      var items = '';
      items+= '<tr>';
      items+= '<td><input type="number" name="khatian_cs[]" class="form-control form-control-sm"></td>';
      items+= '<td><input type="number" name="khatian_sa[]" class="form-control form-control-sm"></td>';
      items+= '<td><input type="number" name="khatian_rs[]" class="form-control form-control-sm"></td>';
      items+= '<td><input type="number" name="khatian_bs[]" class="form-control form-control-sm"></td>';
      items+= '<td><input type="number" name="dag_cs[]" class="form-control form-control-sm"></td>';
      items+= '<td><input type="number" name="dag_sa[]" class="form-control form-control-sm"></td>';
      items+= '<td><input type="number" name="dag_rs[]" class="form-control form-control-sm"></td>';
      items+= '<td><input type="number" name="dag_bs[]" class="form-control form-control-sm"></td>';
      items+= '<td><input type="number" name="mutation_no[]" class="form-control form-control-sm"></td>';
      items+= '<td><input type="number" name="land_area[]" class="form-control form-control-sm"></td>';
      items+= '<td><a href="javascript:void(0);" class="btn btn-block btn-danger btn-sm" onclick="removeKhajnaDagRow(this)"> <i class="fa fa-minus-circle"></i> Remove </a></td>';
      items+= '</tr>';
      
      $('#khajnaDegDiv tr:last').after(items);
      datefunc();
   });

   function removeKhajnaDagRow(id){ 
      $(id).closest("tr").remove();
   }

   // Khajna
   $("#addKhajna").click(function(e) {
      var items = '';
      items+= '<tr>';
      items+= '<td><input type="number" name="receipt_no[]" class="form-control form-control-sm"></td>';
      items+= '<td><input type="text" name="payment_date[]" class="datepicker form-control form-control-sm"></td>';         
      items+= '<td><input type="number" name="amount[]" class="form-control form-control-sm"></td>';
      items+= '<td><select name="khajna_year[]" class="form-control form-control-sm"><?php echo $year_data; ?></select></td>';
      items+= '<td><input type="file" name="khajna_file[]" class="form-control form-control-sm"></td>';
      items+= '<td><input type="text" name="note[]" class="form-control form-control-sm"></td>';
      items+= '<td><a href="javascript:void(0);" class="btn btn-block btn-danger btn-sm" onclick="removeKhajnaRow(this)"> <i class="fa fa-minus-circle"></i> Remove </a></td>';
      items+= '</tr>';
      
      $('#khajnaDiv tr:last').after(items);
      datefunc();
   });

   function removeKhajnaRow(id){ 
      $(id).closest("tr").remove();
   }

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
