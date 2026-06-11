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
         .tg  {border-collapse:collapse;border-spacing:0;}
         .tg td{font-family:Arial, sans-serif;font-size:14px;padding:3px 10px;border-style:solid;border-width:1px;overflow:hidden;word-break:normal;color: black; background: #ffffff;}
         .tg th{font-family:Arial, sans-serif;font-size:14px;font-weight:normal;padding:3px 10px;border-style:solid;border-width:1px;overflow:hidden;word-break:normal;font-weight: bold; vertical-align: top}
         .tg .tg-9vst{background-color:#c0c0c0;text-align:left;}
         .tg .tg-9vst2{background-color:#efefef;text-align:center;}
         /*background color:759c05*/
         .heading-pdn{font-weight: bold; border-bottom: 1px solid #ccc; font-size: 16px; background: #afaeae; color: #212529; padding: 10px;}
         tr.heading-table{background:#c0c0c0;}
         .table-bordered td, .table-bordered th{padding: 4px 10px;border: 1px solid #9e9e9e;}
         .mp0{margin: 0px; padding: 0px;} 
</style>
<section class="content">
   <div class="container-fluid">
      <div class="row">
         <div class="col-md-12">

            <div class="card card-success">
               <div class="card-header">
                  <h3 class="card-title"><?=$meta_title?></h3>
               </div> <!-- /.card-header -->
               <?php 
               $attributes = array();
               echo form_open_multipart(uri_string(), $attributes);
               ?> 
               <div class="card-body">
                <?php if($this->session->flashdata('success')):?>
                     <div class="alert alert-success">
                        <a class="close" data-dismiss="alert">&times;</a>
                        <?php echo $this->session->flashdata('success');;?>
                     </div>
                  <?php endif; ?>
                  <div class="row">
                     <div class="col-lg-12">
                        <h4 class="heading-pdn"> Basic Information</h4>
                        <table class="tg table table-bordered" style="width: 80%; float: left;">
                           <tr>
                              <th class="tg-9vst" style="width: 20%;">UPI</th>
                              <td class="tg-031e" style="width: 30%;">
                                 <select class="form-control form-control-sm" id="upi_info" name="upi_info">
                                    <option value="">--select--</option>
                                    <?php foreach ($property_info as $key => $value) { ?>
                                    <option value="<?=$value['id']?>"><?=$value['upi']?></option>
                                    <?php } ?>
                                 </select>
                              </td>
                              <th class="tg-9vst" style="width: 20%;"></th>
                              <td class="tg-031e" style="width: 30%;"></td>
                           </tr>
                           <tr>
                              <th class="tg-9vst" style="width: 20%;">Project Name</th>
                              <td class="tg-031e" style="width: 30%;"><p class="mp0" id="project_name"></p></td>
                              <th class="tg-9vst" style="width: 20%;">Property Type</th>
                              <td class="tg-031e" style="width: 30%;"><p class="mp0" id="type_name"></p></td>
                          
                           </tr>
                           <tr id="square_size"></tr>
                           <tr>
                              <th class="tg-9vst">Property Status</th>
                              <td class="tg-031e"><p class="mp0" id="status_name"></p></td>
                              <th class="tg-9vst">Deed No</th>
                              <td class="tg-031e"><p class="mp0" id="deed_no"></p></td>
                           </tr>
                           <tr>
                              <th class="tg-9vst">Deed Date</th>
                              <td class="tg-031e"><p class="mp0" id="deed_date"></p></td>
                              <th class="tg-9vst">Division</th>
                              <td class="tg-031e"><p class="mp0" id="div_name"></p></td>
                          
                           </tr>
                           <tr>
                              <th class="tg-9vst">District</th>
                              <td class="tg-031e"><p class="mp0" id="dis_name"></p></td>
                              <th class="tg-9vst">Police Station</th>
                              <td class="tg-031e"><p class="mp0" id="upa_name"></p></td>
                           </tr>
                        </table>

                        <div style="float: right;" id="qrcode"></div>
                     </div>

                     <div class="col-lg-12">
                        <table class="table table-bordered">
                           <thead>
                              <tr  class="heading-table">
                                 <th colspan="3" style="">Ownership List</th>
                              </tr>
                              <tr class="heading-table">
                                 <th>Owner Name</th>
                                 <th>Ownership (%) </th>
                                 <th>Note</th>
                              </tr>
                           </thead>
                           <tbody id="owner_row"></tbody>
                        </table>
                     </div>

                     <div class="col-lg-12">
                        <table class="table table-bordered">
                           <thead>
                              <tr  class="heading-table">
                                 <th colspan="11" style="">Land Information</th>
                              </tr>
                              <tr class="heading-table">
                                <th colspan="4" class="text-center">Khatian</th>
                                <th colspan="4" class="text-center">Dag</th>
                                <th class="text-center">Mutation</th>
                                <th class="text-center">Land Size</th>
                                <th class="text-center">Sale Size</th>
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
                                <th>Decimal</th>
                              </tr>
                           </thead>
                           <tbody id="kd_size"></tbody>
                        </table>
                     </div>

                  </div>
               </div>
               <div class="card-footer">
                  <input type="submit" name="submit" id="submit" value="Save" onclick="return confirm('Are you sure you want to Sale this Property?');" class="btn btn-primary float-right">
               </div>
               <?php echo form_close(); ?>
            </div>
         </div> 
      </div> <!-- /.row -->

   </div> <!-- /.container-fluid -->
</section>

