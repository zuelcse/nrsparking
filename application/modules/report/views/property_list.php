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

<section class="content">
   <div class="container-fluid">
      <div class="row">
         <div class="col-md-12">

            <div class="card">
               <div class="card-header">
                  <h3 class="card-title"><?=$meta_title?></h3>
               </div> <!-- /.card-header -->
               <div class="card-body">
                  <table class="table table-bordered">
                     <thead>                  
                        <tr>
                           <th style="width: 10px">#</th>
                           <th>UPI No.</th>
                           <th>Project Type</th>
                           <th>Propery Type</th>
                           <th>Property Status</th>
                           <th width="100">Action</th>
                        </tr>
                     </thead>
                     <tbody>
                     <?php 
                     $sl=0;
                     foreach ($results as $row) { 
                        $sl++; ?>
                        <tr>
                           <td><?=$sl?></td>
                           <td><?=$row->upi?></td>
                           <td><?=$row->project_id?></td>
                           <td><?=$row->property_type_id?></td>
                           <td><span class="badge bg-danger"><?=$row->property_status_id?></span></td>
                           <td>
                              <div class="btn-group">
                                 <button type="button" class="btn btn-success">Action</button>
                                 <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown">
                                    <span class="caret"></span>
                                    <span class="sr-only">Toggle Dropdown</span>
                                 </button>
                                 <div class="dropdown-menu" role="menu">
                                    <a class="dropdown-item" href="#">Details Property</a>
                                    <a class="dropdown-item" href="#">Edit Property</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="#">Delete</a>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <?php } ?>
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