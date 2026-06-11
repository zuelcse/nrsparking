<section class="content-header">
   <div class="container-fluid">
      <div class="row mb-2">
         <div class="col-sm-6">
            <h1><?=$meta_title?></h1>
         </div>
         <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
               <li class="breadcrumb-item"><a href="<?=base_url('dashboard')?>">Home</a></li>
               <!-- <li class="breadcrumb-item active"><?=$module_title?></li> -->
               <li class="breadcrumb-item active"><?=$meta_title?></li>
            </ol>
         </div>
      </div>
   </div> <!-- /.container-fluid -->
</section>

<section class="content">
   <div class="container-fluid">
      <div class="row">
         <div class="col-md-12">

            <div class="card card-success">
               <div class="card-header">
                  <h3 class="card-title"><?=$meta_title?></h3>
               </div> <!-- /.card-header -->
               <div class="card-body">
                  <?php if($this->session->flashdata('success')):?>
                     <div class="alert alert-success">
                        <a class="close" data-dismiss="alert">&times;</a>
                        <?php echo $this->session->flashdata('success');;?>
                     </div>
                  <?php endif; ?>
                  <table class="table table-bordered">
                     <thead>                  
                        <tr>
                           <th style="width: 10px">#</th>
                           <th>UPI No.</th>
                           <th>Project Type</th>
                           <th>Propery Type</th>
                           <th>Property Status</th>
                           <th>Ownership</th>
                           <th>Total Land Size</th>
                           <th>Owned Land</th>
                           <th width="100">Action</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php 
                        $sl=0;
                        $total_ownd =0;
                        $total_land =0;
                        foreach ($info as $row) { 
                           $sl++; ?>
                           <tr>
                              <td><?=$sl?></td>
                              <td><?=$row['upi']?></td>
                              <td><?=$row['project_name']?></td>
                              <td><?=$row['type_name']?></td>
                              <td><span class="badge bg-danger"><?=$row['status_name']?></span></td>
                              <td><?=$row['ownership']?></td>
                              <td><?=$row['land_area']?></td>
                              <td><?=number_format(($owned = $row['land_area']*$row['ownership']/100),4)?></td>
                              <td>
                                 <div class="btn-group">
                                    <button type="button" class="btn btn-success">Action</button>
                                    <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown">
                                       <span class="caret"></span>
                                       <span class="sr-only">Toggle Dropdown</span>
                                    </button>
                                    <div class="dropdown-menu float-left" role="menu">
                                       <a class="dropdown-item" href="<?=base_url('property/property_details/'.$row['property_id'])?>"><i class="fas fa-info-circle"></i> Details Property</a>
                                       <?php if ($this->ion_auth->in_group(array('admin'))){ ?>
                                       <a class="dropdown-item" href="<?=base_url('property/property_edit/'.$row['id'])?>"><i class="fas fa-edit"></i> Edit Property</a>
                                       <?php } ?>
                                       <div class="dropdown-divider"></div>
                                       <?php if ($this->ion_auth->in_group(array('admin'))){ ?>
                                       <a class="dropdown-item" href="<?=base_url('property/delete/'.$row->id)?>"><i class="fas fa-trash"></i> Delete</a>
                                       <?php } ?>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <?php
                           $total_ownd += $owned;
                           $total_land += $row['land_area'];
                            } ?>
                           <tr>
                              <td colspan="6">Total</td>
                              <td><?=number_format($total_land,4)?></td>
                              <td><?=number_format($total_ownd,4)?></td>
                              <td></td>
                           </tr>
                        </tbody>
                     </table>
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