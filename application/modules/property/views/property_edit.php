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
      <div class="row">
         <div class="col-md-12">
            <div class="card card-success">
               <div class="card-header">
                  <h3 class="card-title"><?=$meta_title?></h3>
                  <a href="javascript:history.back()" title="Go Back" class="float-right"><i class="far fa-lg fa-caret-square-left"></i></a>
               </div>          

               <?php 
               $attributes = array('id' => '');
               echo form_open_multipart(uri_string(), $attributes);
               ?> 
               <div class="card-body">

                  <div><?php //echo validation_errors(); ?></div>
                  <?php if($this->session->flashdata('success')):?>
                     <div class="alert alert-success">
                        <a class="close" data-dismiss="alert">&times;</a>
                        <?php echo $this->session->flashdata('success');;?>
                     </div>
                  <?php endif; ?>

                  <ul class="nav nav-tabs" role="tablist">
                     <li class="nav-item">
                        <a class="nav-link active" id="basic-tab" data-toggle="pill" href="#basic" role="tab" aria-controls="basic" aria-selected="true"><b>Basic Information</b></a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" id="khajna-tab" data-toggle="pill" href="#khajna" role="tab" aria-controls="khajna" aria-selected="false"><b>Khajna and Dag Number</b></a>
                     </li>
                     <li class="nav-item">
                        <a class="nav-link" id="upload-tab" data-toggle="pill" href="#upload" role="tab" aria-controls="upload" aria-selected="false"><b>Upload Documents</b></a>
                     </li>
                  </ul>

                  <div class="tab-content">
                     <div class="tab-pane fade show active" id="basic" role="tabpanel" aria-labelledby="basic-tab">
                        <br>

                        <fieldset class="col-md-12">      
                           <legend>Basic Information</legend>
                           <div class="row row-form">
                              <div class="col-4">
                                 <div class="form-group">
                                    <label>UPI <span class="required">*</span></label>
                                    <div><?php echo form_error('upi'); ?></div>
                                    <input type="text" name="upi" value="<?=set_value('upi', $info->upi)?>" class="form-control form-control-sm">
                                 </div>
                              </div>
                              <div class="col-4">
                                 <div class="form-group">
                                    <label>Project Name</label>
                                    <?php echo form_error('project_id');
                                    $more_attr = 'class="form-control form-control-sm" ';
                                    echo form_dropdown('project_id', $project_name, set_value('project_id',$info->project_id), $more_attr);
                                    ?>               
                                 </div>
                              </div>
                              <div class="col-4">
                                 <div class="form-group">
                                    <label>Property Type</label>
                                    <?php echo form_error('property_type_id');
                                    $more_attr = 'class="form-control form-control-sm" id="property_type"';
                                    echo form_dropdown('property_type_id', $property_type, set_value('property_type_id',$info->property_type_id), $more_attr);
                                    ?>               
                                 </div>
                              </div>
                              <!-- Square Size Box Information -->
                              <div class="<?=$info->property_type_id != 6?'col-4':''?>" id="square_size_fld">
                              <?php if ($info->property_type_id != 6) {?>
                                 <div class="form-group">
                                    <label>Square Size (Ft)</label>
                                    <div><?php echo form_error('square_size'); ?></div>
                                    <input type="text" name="square_size" value="<?=set_value('square_size', $info->square_size)?>" class="form-control form-control-sm">
                                 </div>
                              <?php } ?>
                              </div>
                              <div class="col-4">
                                 <div class="form-group">
                                    <label>Property Status</label>
                                    <?php echo form_error('property_status_id');
                                    $more_attr = 'class="form-control form-control-sm" ';
                                    echo form_dropdown('property_status_id', $property_status, set_value('property_status_id',$info->property_status_id), $more_attr);
                                    ?>               
                                 </div>
                              </div>
                              <div class="col-4">
                                 <div class="form-group">
                                    <label>Deed No. <span class="required">*</span></label>
                                    <div><?php echo form_error('deed_no'); ?></div>
                                    <input type="text" name="deed_no" value="<?=set_value('deed_no', $info->deed_no)?>" class="form-control form-control-sm">
                                 </div>
                              </div>
                              <div class="col-4">
                                 <div class="form-group">
                                    <label>Deed Date <span class="required">*</span></label>
                                    <input type="text" name="deed_date" value="<?=set_value('deed_date', $info->deed_date)?>" class="datepicker form-control form-control-sm">
                                 </div>
                              </div>
                              <div class="col-4">
                                 <div class="form-group">
                                    <label class="form-label">Division</label>
                                    <?php echo form_error('division_id');
                                    $more_attr = 'class="form-control form-control-sm" id="division"';
                                    echo form_dropdown('division_id', $divisions, set_value('division_id',$info->division_id), $more_attr);
                                    ?>    
                                 </div>
                              </div>
                              <div class="col-4">
                                 <div class="form-group">
                                    <label class="form-label">District</label>                             
                                    <?php echo form_error('district_id');
                                    $more_attr = 'class="distirict_val form-control form-control-sm" id="district"';
                                    echo form_dropdown('district_id', $districts, set_value('district_id', $info->district_id), $more_attr);
                                    ?>  
                                 </div>
                              </div>
                              <div class="col-4">
                                 <div class="form-group">
                                    <label class="form-label">Police Station</label>
                                    <?php echo form_error('upazila_id');
                                    $more_attr = 'class="upazila_thana_val form-control form-control-sm" id="upazila_thana"';
                                    echo form_dropdown('upazila_id', $upazilas, set_value('upazila_id', $info->upazila_id), $more_attr);
                                    ?>
                                 </div>
                              </div>

                              <div class="col-4">
                                 <div class="form-group">
                                    <label>Sub Reg Office</label>
                                    <?php echo form_error('sub_reg_id');
                                    $more_attr = 'class="sub_reg_val form-control form-control-sm" ';
                                    echo form_dropdown('sub_reg_id', $sub_reg_office, set_value('sub_reg_id',$info->sub_reg_id), $more_attr);
                                    ?>
                                 </div>
                              </div>
                              <div class="col-4">
                                 <div class="form-group">
                                    <label>Mouza</label>
                                    <?php echo form_error('mouja_id');
                                    $more_attr = 'class="mouza_val form-control form-control-sm" ';
                                    echo form_dropdown('mouja_id', $mouza, set_value('mouja_id',$info->mouja_id), $more_attr);   
                                    ?>
                                 </div>
                              </div>
                           </div>
                        </fieldset>

                        <fieldset class="col-md-12">      
                           <legend>Ownership List</legend>
                           <div id="msgOwner"></div>
                           <input type="hidden" value="<?=count($owner)?>" name="owner_sl" id="owner_sl">
                           <table width="100%" border="1" id="ownerDiv">
                              <tr>
                                 <th width="30%">Owner Name</th>
                                 <th width="20%">Ownership (%)</th>
                                 <th width="35%">Note</th>
                                 <th width="10%"> <a href="javascript:void(0);" id="addRow" class="btn btn-block btn-success btn-sm"> <i class="fa fa-plus-circle"></i> Add More</a> </th>
                              </tr>
                              <?php $owner_sl = 0; foreach ($owner as $row) { ?>
                              <tr>
                                 <input type="hidden" name="hide_owner_id[]" value="<?=$row->id?>">
                                 <td> <?php 
                                    $more_attr = 'class="form-control form-control-sm"';
                                    echo form_dropdown('owner_id[]', $owners, set_value('owner_id', $row->owner_id), $more_attr); 
                                    ?> 
                                 </td>
                                 <td><input name="ownership[]" value="<?=$row->ownership?>" type="text" class="form-control form-control-sm" id="owner_<?= ++$owner_sl?>"  onkeyup="ownership_check()"></td>
                                 <td><input name="note[]" value="<?=$row->note?>" type="text" class="form-control form-control-sm"></td>
                                 <td width="100">
                                    <a href="javascript:void();" data-id="<?=$row->id?>" onclick="removeRowOwnerFunc(this)" class="btn btn-block btn-danger btn-sm"> <i class="fa fa-minus-circle"></i> Remove</a> 
                                 </td>
                              </tr>
                              <?php }?>
                              <tr></tr>
                           </table>
                        </fieldset> 
                     </div>

                     <div class="tab-pane fade" id="khajna" role="tabpanel" aria-labelledby="khajna-tab">
                        <br>
                        <fieldset class="col-md-12">      
                           <legend>Khajna and Dag No.</legend>
                           <div id="msgKhatian"></div>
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

                              <?php foreach ($property_khatian as $row) { ?>
                              <tr>
                                 <input type="hidden" name="hide_khatian_id[]" value="<?=$row->id?>">
                                 <td><input name="khatian_cs[]" value="<?=$row->khatian_cs?>" type="text" class="form-control input-sm"></td>
                                 <td><input name="khatian_sa[]" value="<?=$row->khatian_sa?>" type="text" class="form-control input-sm"></td>
                                 <td><input name="khatian_rs[]" value="<?=$row->khatian_rs?>" type="text" class="form-control input-sm"></td>
                                 <td><input name="khatian_bs[]" value="<?=$row->khatian_bs?>" type="text" class="form-control input-sm"></td>
                                 <td><input name="dag_cs[]" value="<?=$row->dag_cs?>" type="text" class="form-control input-sm"></td>
                                 <td><input name="dag_sa[]" value="<?=$row->dag_sa?>" type="text" class="form-control input-sm"></td>
                                 <td><input name="dag_rs[]" value="<?=$row->dag_rs?>" type="text" class="form-control input-sm"></td>
                                 <td><input name="dag_bs[]" value="<?=$row->dag_bs?>" type="text" class="form-control input-sm"></td>
                                 <td><input name="mutation_no[]" value="<?=$row->mutation_no?>" type="text" class="form-control input-sm"></td>
                                 <td><input name="land_area[]" value="<?=$row->land_area?>" type="text" class="form-control input-sm"></td>
                                 <td width="100">
                                    <a href="javascript:void();" data-id="<?=$row->id?>" onclick="removeRowKhatianFunc(this)" class="btn btn-block btn-danger btn-sm"> <i class="fa fa-minus-circle"></i> Remove</a> 
                                 </td>
                              </tr>
                              <?php } ?>
                              <tr></tr>
                           </table>
                        </fieldset> 

                        <fieldset class="col-md-12">      
                           <legend>Khajna Receipt</legend>
                           <div id="msgKhajna"></div>
                           <table width="100%" border="1" id="khajnaDiv">
                              <tr>
                                 <th width="10%">Receipt No.</th>
                                 <th width="15%">Date</th>
                                 <th width="15%">Amount</th>
                                 <th width="10%">Khajna Year</th>
                                 <th width="15%">Note</th>
                                 <th width="10%"> <a href="javascript:void(0);" id="addKhajna" class="btn btn-block btn-success btn-sm"> <i class="fa fa-plus-circle"></i> Add More</a> </th>
                              </tr>

                              <?php foreach ($property_khajna as $row) { ?>
                              <tr>
                                 <input type="hidden" name="hide_khajna_id[]" value="<?=$row->id?>">
                                 <td><input name="receipt_no[]" value="<?=$row->receipt_no?>" type="text" class="form-control input-sm"></td>
                                 <td><input name="payment_date[]" value="<?=$row->payment_date?>" type="text" class="form-control input-sm"></td>
                                 <td><input name="amount[]" value="<?=$row->amount?>" type="text" class="form-control input-sm"></td>
                                 <td><input name="khajna_year[]" value="<?=$row->khajna_year?>" type="text" class="form-control input-sm"></td>
                                 <td><input name="note[]" value="<?=$row->note?>" type="text" class="form-control input-sm"></td>
                                 <td width="100">
                                    <a href="javascript:void();" data-id="<?=$row->id?>" onclick="removeRowKhajnaFunc(this)" class="btn btn-block btn-danger btn-sm"> <i class="fa fa-minus-circle"></i> Remove</a> 
                                 </td>
                              </tr>
                              <?php } ?>
                              <tr></tr>
                           </table>
                        </fieldset> 

                        <fieldset class="col-md-12">      
                           <legend>Document Location</legend>
                           <?php
                              if($info->original_document_type==1){
                                 $original_selected_bank = 'selected';
                                 $original_selected_archive = '';
                              }else{
                                 $original_selected_bank = '';
                                 $original_selected_archive = 'selected';
                              }
                              if($info->copy_document_type==1){
                                 $copy_selected_bank = 'selected';
                                 $copy_selected_archive = '';
                              }else{
                                 $copy_selected_bank = '';
                                 $copy_selected_archive = 'selected';
                              }
                           ?>
                           <div class="row row-form">
                              <div class="col-4">
                                 <div class="form-group">
                                    <label>Original Document Location</label>
                                    <select name="original_document_type" id="original_document_location" onchange="originalDocumentLocationFunc();"  class="form-control form-control-sm" style="width: 100%;">
                                       <option value=""> Select Document Location</option>
                                       <option value="1" <?=$original_selected_bank?>>Bank Location</option>
                                       <option value="2" <?=$original_selected_archive?>>Archive Location</option>
                                    </select>
                                 </div>
                              </div>
                           </div>

                           <div class="row row-form" id="original_bank">
                              <div class="col-2">
                                 <div class="form-group">
                                    <label style="border-bottom: 1px solid #c4c0c0">Bank Select</label>
                                 </div>
                              </div>
                              <div class="col-5">
                                 <div class="form-group">
                                    <label>Bank Name</label>
                                    <?php echo form_error('original_bank_id');
                                    $more_attr = 'class="form-control form-control-sm" ';
                                    echo form_dropdown('original_bank_id', $bank_name, set_value('original_bank_id', $info->original_bank_id), $more_attr);
                                    ?>               
                                 </div>
                              </div>
                              <div class="col-5">
                                 <div class="form-group">
                                    <label>Branch Name</label>
                                    <?php echo form_error('original_bank_branch_id');
                                    $more_attr = 'class="form-control form-control-sm" ';
                                    echo form_dropdown('original_bank_branch_id', $branch_name, set_value('original_bank_branch_id', $info->original_bank_branch_id), $more_attr);
                                    ?>               
                                 </div>
                              </div>
                           </div>

                           <div class="row row-form" id="original_archive">
                              <div class="col-2">
                                 <div class="form-group">
                                    <label style="border-bottom: 1px solid #c4c0c0">Archive center</label>
                                 </div>
                              </div>
                              <div class="col-4">
                                 <div class="form-group">
                                    <label>Name</label>
                                    <?php echo form_error('original_archive_name');
                                    $more_attr = 'class="form-control form-control-sm" ';
                                    echo form_dropdown('original_archive_name', $archive_center, set_value('original_archive_name', $info->original_archive_name), $more_attr);
                                    ?>
                                 </div>
                              </div>
                              <div class="col-2">
                                 <div class="form-group">
                                    <label>Rack</label>
                                    <?php echo form_error('original_archive_rack_id');
                                    $more_attr = 'class="form-control form-control-sm" ';
                                    echo form_dropdown('original_archive_rack_id', $rack_name, set_value('original_archive_rack_id', $info->original_archive_rack_id), $more_attr);
                                    ?>               
                                 </div>
                              </div>
                              <div class="col-2">
                                 <div class="form-group">
                                    <label>Shelf</label>
                                    <?php echo form_error('original_archive_shelf_id');
                                    $more_attr = 'class="form-control form-control-sm" ';
                                    echo form_dropdown('original_archive_shelf_id', $shelf_name, set_value('original_archive_shelf_id', $info->original_archive_shelf_id), $more_attr);
                                    ?>               
                                 </div>
                              </div>

                              <div class="col-2">
                                 <div class="form-group">
                                    <label>Box</label>
                                    <?php echo form_error('original_archive_box_id');
                                    $more_attr = 'class="form-control form-control-sm" ';
                                    echo form_dropdown('original_archive_box_id', $box_name, set_value('original_archive_box_id', $info->original_archive_box_id), $more_attr);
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
                                       <option value="1" <?=$copy_selected_bank?>>Bank Location</option>
                                       <option value="2" <?=$copy_selected_archive?>>Archive Location</option>
                                    </select>
                                 </div>
                              </div>
                           </div>

                           <div class="row row-form" id="copy_bank">
                              <div class="col-2">
                                 <div class="form-group">
                                    <label style="border-bottom: 1px solid #c4c0c0">Bank Select</label>
                                 </div>
                              </div>
                              <div class="col-5">
                                 <div class="form-group">
                                    <label>Bank Name</label>
                                    <?php echo form_error('copy_bank_id');
                                    $more_attr = 'class="form-control form-control-sm" ';
                                    echo form_dropdown('copy_bank_id', $bank_name, set_value('copy_bank_id', $info->copy_bank_id), $more_attr);
                                    ?>               
                                 </div>
                              </div>
                              <div class="col-5">
                                 <div class="form-group">
                                    <label>Branch Name</label>
                                    <?php echo form_error('copy_bank_branch_id');
                                    $more_attr = 'class="form-control form-control-sm" ';
                                    echo form_dropdown('copy_bank_branch_id', $branch_name, set_value('copy_bank_branch_id', $info->copy_bank_branch_id), $more_attr);
                                    ?>               
                                 </div>
                              </div>
                           </div>

                           <div class="row row-form" id="copy_archive">
                              <div class="col-2">
                                 <div class="form-group">
                                    <label style="border-bottom: 1px solid #c4c0c0">Archive center</label>
                                 </div>
                              </div>
                              <div class="col-4">
                                 <div class="form-group">
                                    <label>Name</label>
                                    <?php echo form_error('copy_archive_name');
                                    $more_attr = 'class="form-control form-control-sm" ';
                                    echo form_dropdown('copy_archive_name', $archive_center, set_value('copy_archive_name', $info->copy_archive_name), $more_attr);
                                    ?>
                                 </div>
                              </div>
                              <div class="col-2">
                                 <div class="form-group">
                                    <label>Rack</label>
                                    <?php echo form_error('copy_archive_rack_id');
                                    $more_attr = 'class="form-control form-control-sm" ';
                                    echo form_dropdown('copy_archive_rack_id', $rack_name, set_value('copy_archive_rack_id', $info->copy_archive_rack_id), $more_attr);
                                    ?>               
                                 </div>
                              </div>
                              <div class="col-2">
                                 <div class="form-group">
                                    <label>Shelf</label>
                                    <?php echo form_error('copy_archive_shelf_id');
                                    $more_attr = 'class="form-control form-control-sm" ';
                                    echo form_dropdown('copy_archive_shelf_id', $shelf_name, set_value('copy_archive_shelf_id', $info->copy_archive_shelf_id), $more_attr);
                                    ?>               
                                 </div>
                              </div>
                              <div class="col-2">
                                 <div class="form-group">
                                    <label>Box</label>
                                    <?php echo form_error('copy_archive_box_id');
                                    $more_attr = 'class="form-control form-control-sm" ';
                                    echo form_dropdown('copy_archive_box_id', $box_name, set_value('copy_archive_box_id', $info->copy_archive_box_id), $more_attr);
                                    ?>               
                                 </div>
                              </div>
                           </div>
                        </fieldset>
                     </div>

                     <div class="tab-pane fade" id="upload" role="tabpanel" aria-labelledby="upload-tab">
                        <fieldset class="col-md-12">      
                           <input type="hidden" id="last_insert_property_id" name="last_insert_property_id" value="<?=$info->id?>">
                           <table width="100%" border="1" id="khajnaDiv">
                              <tbody>
                                 <tr>
                                    <th width="70" align="center">Sl No.</th>                                    
                                    <th>File Title</th>
                                    <th>Upload File</th>
                                    <th>File</th>
                                 </tr>
                                 <tr>
                                    <td align="center">1.</td>
                                    <td>Tile Deed</td>
                                    <th><?=$info->title_deed_file?></th>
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
                                    <th><?=$info->baya_deed_file?></th>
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
                                    <th><?=$info->cs_file?></th>
                                    <td>
                                       <input type="file" name="file_title" id="file_3" class="form-control form-control-sm float-left" style="width: 80%;"> 
                                       <button type="button" onclick="fileUploadAjax(3)" class="btn btn-success btn-sm float-right">Upload</button>

                                       <div class="clearfix"></div>
                                       <div id="msg3"></div>
                                       <div class="progress progress-sm" id="progress3" style="display:none;">
                                          <div class="progress-bar bg-success progress-bar-striped" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                       </div>
                                    </td>
                                 </tr>

                                 <tr>
                                    <td align="center">4.</td>
                                    <td>S.A</td>
                                    <th><?=$info->sa_file?></th>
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
                                    <th><?=$info->rs_file?></th>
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
                                    <th><?=$info->bs_file?></th>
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
                                    <th><?=$info->mutation_file?></th>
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
                                    <th><?=$info->dcr_file?></th>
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
                                    <th><?=$info->halafnama_file?></th>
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
                                    <th><?=$info->aam_muktarnama_file?></th>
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
                                    <td>Other's</td>
                                    <th><?=$info->others_file?></th>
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
                        </fieldset> 
                     </div>
                  </div>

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
      items+= '<td><input type="number" name="ownership[]" value="ownership[]" class="form-control form-control-sm"></td>';
      items+= '<td><input type="text" name="note[]" class="form-control form-control-sm"></td>';
      items+= '<td><a href="javascript:void(0);" class="btn btn-block btn-danger btn-sm" onclick="removeRow(this)"> <i class="fa fa-minus-circle"></i> Remove </a></td>';
      items+= '</tr>';

      $('#ownerDiv tr:last').after(items);
   });

   function removeRow(id){ 
      $(id).closest("tr").remove();
   }   

   function removeRowOwnerFunc(id){ 
      var dataId = $(id).attr("data-id");

      if (confirm("Are you sure you want to delete this information from database?") == true) {
         $.ajax({
            type: "POST",
            url: hostname+"property/ajax_owner_del/"+dataId,
            success: function (response) {
               $("#msgOwner").addClass('alert alert-danger').html(response);
               $(id).closest("tr").remove();
            }
         });
      }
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

   function removeRowKhatianFunc(id){ 
      var dataId = $(id).attr("data-id");

      if (confirm("Are you sure you want to delete this information from database?") == true) {
         $.ajax({
            type: "POST",
            url: hostname+"property/ajax_khatian_del/"+dataId,
            success: function (response) {
               $("#msgKhatian").addClass('alert alert-danger').html(response);
               $(id).closest("tr").remove();
            }
         });
      }
   }

   // Khajna
   $("#addKhajna").click(function(e) {
      var items = '';
      items+= '<tr>';
      items+= '<td><input type="number" name="receipt_no[]" class="form-control form-control-sm"></td>';
      items+= '<td><input type="text" name="payment_date[]" class="datepicker form-control form-control-sm"></td>';         
      items+= '<td><input type="number" name="amount[]" class="form-control form-control-sm"></td>';
      items+= '<td><select name="khajna_year[]" class="form-control form-control-sm"><?php echo $year_data; ?></select></td>';
      items+= '<td><input type="text" name="note[]" class="form-control form-control-sm"></td>';
      items+= '<td><a href="javascript:void(0);" class="btn btn-block btn-danger btn-sm" onclick="removeKhajnaRow(this)"> <i class="fa fa-minus-circle"></i> Remove </a></td>';
      items+= '</tr>';

      $('#khajnaDiv tr:last').after(items);
      datefunc();
   });

   function removeKhajnaRow(id){ 
      $(id).closest("tr").remove();
   }

   function removeRowKhajnaFunc(id){ 
      var dataId = $(id).attr("data-id");

      if (confirm("Are you sure you want to delete this information from database?") == true) {
         $.ajax({
            type: "POST",
            url: hostname+"property/ajax_khajna_del/"+dataId,
            success: function (response) {
               $("#msgKhajna").addClass('alert alert-danger').html(response);
               $(id).closest("tr").remove();
            }
         });
      }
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


   function originalDocumentLocationFunc() {
     var x = document.getElementById("original_document_location").value;
      if(x == 1) {
         $('#original_bank').show(); 
         $('#original_archive').hide();
      } else {
         $('#original_bank').hide(); 
         $('#original_archive').show(); 
      }
   }


   function copyDocumentLocationFunc() {
     var x = document.getElementById("copy_document_location").value;
      if(x == 1) {
         $('#copy_bank').show(); 
         $('#copy_archive').hide();
      } else {
         $('#copy_bank').hide(); 
         $('#copy_archive').show(); 
      }
   }
      

   $(function () {
      datefunc();
      originalDocumentLocationFunc();
      copyDocumentLocationFunc();

      // Group Type Hide/Show
     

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
      $('#daterange-btn').daterangepicker({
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
