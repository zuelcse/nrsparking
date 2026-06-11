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
                  <?php if($this->session->flashdata('success')){ ?>
                    <div class="alert alert-success text-center">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                            <?php echo $this->session->flashdata('success'); ?>
                        </div>
                    <?php } ?>
                  <table id="example1" class="table table-bordered">
                     <thead>                  
                        <tr style="font-size: 13px;">
                           <th style="width: 10px">Sl No.</th>
                           <th>Token No.</th>
                           <th>Name</th>
                           <th>Phone</th>
                           <th>Car Model</th>
                           <th>Car Reg. Num.</th>
                           <th>Park Status</th>
                           <th>Rate (AUD)</th>
                           <th>Booking Quantity</th>
                           <th>Amount (AUD)</th>
                           <th>Booking (Date/Time)</th>
                           <th>Paid At</th>
                           <th>Check In (Date/Time)</th>
                           <th>Check Out (Date/Time)</th>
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
                              <td><?=$row->token_no?></td>
                              <td><?=$row->first_name?></td>
                              <td><?=$row->phone?></td>
                              <td><?=$row->brand_model?></td>
                              <td><?=$row->reg_no?></td>
                              <td><?=$row->title?></td>
                              <td><?=$row->rate?></td>
                              <td><?=$row->unit_qty?></td>
                              <td><?=$row->amount?></td>
                              <!-- <td><?=$row->booking_date?></td> -->
                              <td><?=$row->created?></td>
                              <td><?=$row->paid_at?></td>
                              <td><?=$row->check_in_datetime?></td>
                              <td><?=$row->check_out_datetime?></td>
                              <td>
                                 <div class="btn-group">
                                    <button type="button" class="btn btn-success">Action</button>
                                    <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown">
                                       <span class="caret"></span>
                                       <span class="sr-only">Toggle Dropdown</span>
                                    </button>
                                    <div class="dropdown-menu float-left" role="menu">
                                       <?php if($row->token_id==null){ ?>
                                          <a class="dropdown-item" href="<?=base_url('car_park_booking/payment/'.$row->id)?>"><i class="fas fa-trash"></i> Payment</a>
                                       <?php } ?>
                                       <?php if($row->token_id != null){ ?>
                                       <a class="dropdown-item" href="<?=base_url('car_park_booking/booking_details/'.$row->id)?>" target="_blank"><i class="fas fa-info-circle"></i> Details</a>
                                       <?php } ?>
                                       <?php if ($this->ion_auth->in_group(array('admin','manager'))){ ?>
                                          <a class="dropdown-item" href="<?=base_url('car_park_booking/edit/'.$row->id)?>"><i class="fas fa-edit"></i> Edit</a>
                                       <?php } ?>
         <?php if ($this->ion_auth->in_group(array('admin','manager')) AND !empty($row->token_no)){ ?>
            <?php if($row->status == 0){ ?>
            <a class="dropdown-item" href="<?=base_url('car_park_booking/arrive/'.$row->id)?>"onclick="return confirm('The Car is Arrived?');"><i class="fas fa-edit"></i> Arrive</a>
            <?php } if($row->status == 1){ ?>
            <a class="dropdown-item" href="<?=base_url('car_park_booking/release/'.$row->id)?>"onclick="return confirm('The Car is Released?');"><i class="fas fa-edit"></i> Release</a>
            <?php } ?>
         <?php } ?>
                                       <?php if ($this->ion_auth->in_group(array('admin'))){ ?>
                                       <div class="dropdown-divider"></div>
                                       <a class="dropdown-item" href="<?=base_url('car_park_booking/booking_delete/'.$row->id)?>" onclick="return confirm('Are you sure you want to delete this Information?');"><i class="fas fa-trash"></i> Delete</a>
                                       <?php } ?>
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

<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true,
      "autoWidth": false,
      "pageLength": 50
    });
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>