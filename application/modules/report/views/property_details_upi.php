   
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1.0"> -->
    <title><?=$meta_title?></title>
    <style type="text/css">
      h1,h2,h3,h4{
        margin:0px;
        padding:0px;
      }
      body {font-family: 'Times New Roman';}
    </style>
</head>
<body>
  <div class="row">
    <h2 style="text-align: center; font-weight: bold; ">Beximco Group</h2>
    <h4 style="text-align: center; font-weight: bold; ">19 Dhanmondi, R/A Rd No. 7, Dhaka 1205</h4>
    <h3 style="text-align: center; font-weight: bold; "><?=$report_title?></h3>
    <br>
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
            .clearfix{height: 20px;}
   </style>
   <section class="content">
      <div class="container-fluid">
         <div class="row">
            <div class="col-md-12">

               <div class="card card-success">
                  <!-- <div class="card-header">
                     <h3 class="card-title"><?=$meta_title?></h3>
                  </div> -->
                  <div class="card-body">
                     <div class="row">
                        <div class="col-lg-12">
                           <h4 class="heading-pdn"> Basic Information</h4>
                           <table class="tg table table-bordered" style="width: 100%; float: left;">
                                 <tr>
                                    <th class="tg-9vst">UPI</th>
                                    <td class="tg-031e"><?=$info->upi?></td>
                               
                                    <th class="tg-9vst">Project Name</th>
                                    <td class="tg-031e"><?=$info->project_name?></td>
                                    <th class="tg-9vst2" style="width: 110px;">QR Code</th>
                                 </tr>
                                 <tr>
                                    <th class="tg-9vst">Property Type</th>
                                    <td class="tg-031e"><?=$info->type_name?></td>
                                
                                    <th class="tg-9vst">Property Status</th>
                                    <td class="tg-031e"><?=$info->status_name?></td>
                                    <td class="tg-9vst2" rowspan="<?=$info->property_type_id != 6 ? 5 : 4?>">
                                    <?php 
                                       if($info->status){ 
                                       $path = base_url('uploads/qrcode/'.$info->id.'.png');
                                    ?>
                                       <img src="<?=$path?>" alt="QR Code" height="90">
                                    <?php }else{echo "---";} ?>
                                    </td>
                                 </tr>

                                 <?php if ($info->property_type_id != 6) { ?>
                                 <tr>
                                    <th class="tg-9vst">Square Size (Ft)</th>
                                    <td class="tg-031e"><?=$info->square_size?></td>
                                    <th class="tg-9vst"></th>
                                    <td class="tg-031e"></td>
                                 </tr>
                                 <?php } ?>
                                 <tr>
                                    <th class="tg-9vst">Deed No.</th>
                                    <td class="tg-031e"><?=$info->deed_no?></td>
                                
                                    <th class="tg-9vst">Deed Date</th>
                                    <td class="tg-031e"><?=$info->deed_date?></td>
                                 </tr>
                                 <tr>
                                    <th class="tg-9vst">Division</th>
                                    <td class="tg-031e"><?=$info->name_en?></td>
                                
                                    <th class="tg-9vst">District</th>
                                    <td class="tg-031e"><?=$info->dis_name_en?></td>
                                 </tr>
                                 <tr>
                                    <th class="tg-9vst">Upazila/Thana</th>
                                    <td class="tg-031e"><?=$info->upa_name_en?></td>
                                    <th class="tg-9vst"></th>
                                    <td class="tg-031e"></td>
                                 </tr>
                              </table> 
                        </div>
<div class="clearfix"></div>
                        <div class="col-lg-12">
                           <h4 class="heading-pdn"> Ownership List</h4>
                           <table class="table table-bordered" style="width: 100%;">
                                 <tr class="heading-table">
                                    <th>Owner Name</th>
                                    <th>Ownership (%) </th>
                                    <th>Note</th>
                                 </tr>
                                 <?php foreach ($owner as $row) { ?>
                                    <tr>
                                       <td> <?=$row->first_name?> </td>
                                       <td> <?=$row->ownership?> </td>
                                       <td> <?=$row->note?></td>
                                    </tr>
                                 <?php } ?>
                           </table>
                        </div>
<div class="clearfix"></div>
                        <div class="col-lg-12">
                           <h4 class="heading-pdn"> Khajna and Dag No.</h4>
                           <table class="table table-bordered" style="width: 100%;">
                                 <tr class="heading-table">
                                   <th colspan="4" class="text-center">Khatian</th>
                                   <th colspan="4" class="text-center">Dag</th>
                                   <th class="text-center">Mutation</th>
                                   <th class="text-center">Land Size</th>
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
                                   
                                 </tr>
                                 <?php foreach ($property_khatian as $row) { ?>
                                    <tr>
                                       <td> <?=$row->khatian_cs?> </td>
                                       <td> <?=$row->khatian_sa?> </td>
                                       <td> <?=$row->khatian_rs?></td>
                                       <td> <?=$row->khatian_bs?></td>
                                       <td> <?=$row->dag_cs?></td>
                                       <td> <?=$row->dag_sa?></td>
                                       <td> <?=$row->dag_rs?></td>
                                       <td> <?=$row->dag_bs?></td>
                                       <td> <?=$row->mutation_no?></td>
                                       <td> <?=$row->land_area?></td>
                                    </tr>
                                 <?php } ?>
                           </table>
                        </div>
<div class="clearfix"></div>
                        <div class="col-lg-12">
                           <h4 class="heading-pdn"> Khajna List</h4>
                           <table class="table table-bordered" style="width: 100%;">
                                 <tr class="heading-table">
                                    <th>Receipt No.</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Khajna Year</th>
                                    <th>Note</th>
                                 </tr>
                                 <?php foreach ($property_khajna as $row) { ?>
                                    <tr>
                                       <td> <?=$row->receipt_no?> </td>
                                       <td> <?=$row->payment_date?> </td>
                                       <td> <?=$row->amount?> </td>
                                       <td> <?=$row->khajna_year?> </td>
                                       <td> <?=$row->note?></td>
                                    </tr>
                                 <?php } ?>
                           </table>
                        </div>
<div class="clearfix"></div>
                        <div class="col-lg-12">
                           <h4 class="heading-pdn"> Document Location List || Original Document Location</h4>
                           <?php
                              if ($info->original_document_type == '1') { ?> 
                              <table class="table table-bordered" style="width: 100%;">
                                 <tr class="heading-table">
                                    <th>Bank Name</th>
                                    <th>Branch</th>
                                 </tr>
                                    <tr>
                                       <td> <?=$info->original_bank_name?> </td>
                                       <td> <?=$info->original_branch_name?> </td>
                                    </tr>
                              </table> 

                           <?php } else { ?>
                                 <table class="table table-bordered" style="width: 100%;">
                                    <tr class="heading-table">
                                       <th>Name</th>
                                       <th>Rack</th>
                                       <th>Shelf</th>
                                       <th>Box</th>
                                    </tr>
                                    <tr>
                                       <td> <?=$info->original_archive_name?> </td>
                                       <td> <?=$info->original_rack_name?> </td>
                                       <td> <?=$info->original_shelf_name?> </td>
                                       <td> <?=$info->original_box_name?> </td>
                                       
                                    </tr>
                                 <?php } ?>
                                 </table> 
                        </div>
<div class="clearfix"></div>
                        <div class="col-lg-12">
                           <h4 class="heading-pdn"> Document Location List || Copy Document Location</h4>
                           <?php
                              if ($info->copy_document_type == '1') { ?> 
                              <table class="table table-bordered" style="width: 100%;">
                                 <tr class="heading-table">
                                    <th>Bank Name</th>
                                    <th>Branch</th>
                                 </tr>
                                    <tr>
                                       <td> <?=$info->copy_bank_name?> </td>
                                       <td> <?=$info->copy_branch_name?> </td>
                                    </tr>
                              </table> 

                           <?php } else { ?>
                                 <table class="table table-bordered" style="width: 100%;">
                                    <tr class="heading-table">
                                       <th>Name</th>
                                       <th>Rack</th>
                                       <th>Shelf</th>
                                       <th>Box</th>
                                    </tr>
                                    <tr>
                                       <td> <?=$info->copy_archive_name?> </td>
                                       <td> <?=$info->copy_rack_name?> </td>
                                       <td> <?=$info->copy_shelf_name?> </td>
                                       <td> <?=$info->copy_box_name?> </td>
                                       
                                    </tr>
                                 <?php } ?>
                                 </table> 
                        </div>
<div class="clearfix"></div>
                        <div class="col-lg-12">
                           <h4 class="heading-pdn">Upload Document</h4>
                              <?php $path = base_url('uploads/docs/'.$info->id.'/'); ?>
                              <table class="table table-bordered" style="width: 100%;">
                                 <tr class="heading-table">
                                    <th width="10%">SL</th>
                                    <th width="25%">Title</th>
                                    <!-- <th>File Name</th> -->
                                    <th>File Name</th>
                                 </tr>
                                 <tr>
                                    <td>1.</td>
                                    <td>Tile Deed</td>
                                    <td>
                                       <?php if($info->title_deed_file != NULL){ ?>
                                          <?=$info->title_deed_file?> <a href="<?=$path.$info->title_deed_file?>" class="right badge badge-danger" target="_blank">Download</a>
                                       <?php } ?>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>2.</td>
                                    <td>Baya Deed</td>
                                    <td>
                                       <?php if($info->baya_deed_file != NULL){ ?>
                                          <?=$info->baya_deed_file?> <a href="<?=$path.$info->baya_deed_file?>" class="right badge badge-danger" target="_blank">Download</a>
                                       <?php } ?>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>3.</td>
                                    <td>C.S</td>
                                    <td>
                                       <?php if($info->cs_file != NULL){ ?>
                                          <?=$info->cs_file?> <a href="<?=$path.$info->cs_file?>" class="right badge badge-danger" target="_blank">Download</a>
                                       <?php } ?>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>4.</td>
                                    <td>S.A</td>
                                    <td>
                                       <?php if($info->sa_file != NULL){ ?>
                                          <?=$info->sa_file?> <a href="<?=$path.$info->sa_file?>" class="right badge badge-danger" target="_blank">Download</a>
                                       <?php } ?>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>5.</td>
                                    <td>R.S</td>
                                    <td>
                                       <?php if($info->rs_file != NULL){ ?>
                                          <?=$info->rs_file?> <a href="<?=$path.$info->rs_file?>" class="right badge badge-danger" target="_blank">Download</a>
                                       <?php } ?>
                                    </td>
                                 </tr>                              
                                 <tr>
                                    <td>6.</td>
                                    <td>B.S</td>
                                    <td>
                                       <?php if($info->bs_file != NULL){ ?>
                                          <?=$info->bs_file?> <a href="<?=$path.$info->bs_file?>" class="right badge badge-danger" target="_blank">Download</a>
                                       <?php } ?>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>7.</td>
                                    <td>Mutation</td>
                                    <td>
                                       <?php if($info->mutation_file != NULL){ ?>
                                          <?=$info->mutation_file?> <a href="<?=$path.$info->mutation_file?>" class="right badge badge-danger" target="_blank">Download</a>
                                       <?php } ?>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>8.</td>
                                    <td>Duplicate Carbon Receipt(DCR)</td>
                                    <td>
                                       <?php if($info->dcr_file != NULL){ ?>
                                          <?=$info->dcr_file?> <a href="<?=$path.$info->dcr_file?>" class="right badge badge-danger" target="_blank">Download</a>
                                       <?php } ?>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>9.</td>
                                    <td>Halafnama</td>
                                    <td>
                                       <?php if($info->halafnama_file != NULL){ ?>
                                          <?=$info->halafnama_file?> <a href="<?=$path.$info->halafnama_file?>" class="right badge badge-danger" target="_blank">Download</a>
                                       <?php } ?>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>10.</td>
                                    <td>Aam Muktarnama</td>
                                    <td>
                                       <?php if($info->aam_muktarnama_file != NULL){ ?>
                                          <?=$info->aam_muktarnama_file?> <a href="<?=$path.$info->aam_muktarnama_file?>" class="right badge badge-danger" target="_blank">Download</a>
                                       <?php } ?>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>11.</td>
                                    <td>Other's</td>
                                    <td>
                                       <?php if($info->others_file != NULL){ ?>
                                          <?=$info->others_file?> <a href="<?=$path.$info->others_file?>" class="right badge badge-danger" target="_blank">Download</a>
                                       <?php } ?>
                                    </td>
                                 </tr>

                              </table> 
                        </div>

                     </div>
                     
                  </div>

                  <!-- /.card-body -->
                  <!-- <div class="card-footer clearfix">
                     <ul class="pagination pagination-sm m-0 float-right">
                        <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
                     </ul>
                  </div> -->
               </div>
               <!-- /.card -->

            </div> 
         </div> <!-- /.row -->

      </div> <!-- /.container-fluid -->
   </section>
    
  </div>
</body>
</html>
