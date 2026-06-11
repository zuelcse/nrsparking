<section class="content-header">
   <div class="container-fluid">
      <div class="row mb-2">
         <div class="col-sm-6">
            <h1>Profile</h1>
         </div>
         <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
               <li class="breadcrumb-item"><a href="<?=base_url()?>">Home</a></li>
               <li class="breadcrumb-item active">User Profile</li>
            </ol>
         </div>
      </div>
   </div><!-- /.container-fluid -->
</section>

<section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-4">

            <!-- Profile Image -->
            <div class="card card-primary card-outline">
              <div class="card-body box-profile">
                <div class="text-center">
                  <img class="profile-user-img img-fluid img-circle"
                       src="<?=base_url()?>awedget/img/default-profile-img.png" alt="User profile picture">
                </div>

                <h3 class="profile-username text-center"><?=$user_info['title_name'].' '.$user_info['first_name'].' '.$user_info['last_name']?></h3>

                <!-- <p class="text-muted text-center"><?=$userDetails->first_name;?></p> -->

              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
            
            <!-- /.card -->
          </div>
          <!-- /.col -->
          <div class="col-md-8">
             <!-- Profile Image -->
            <div class="card card-primary card-outline">
              <div class="card-body box-profile">

                <ul class="list-group list-group-bordered mb-3">
                  <li class="list-group-item">
                    <b>Title Name</b> <a class="float-right"><?=$user_info['title_name']?></a>
                  </li>
                  <li class="list-group-item">
                    <b>First Name</b> <a class="float-right"><?=$user_info['first_name']?></a>
                  </li>
                  <li class="list-group-item">
                    <b>Middle Name</b> <a class="float-right"><?=$user_info['last_name']?></a>
                  </li>
                  <li class="list-group-item">
                    <b>Surname</b> <a class="float-right"><?=$user_info['surname']?></a>
                  </li>
                  <li class="list-group-item">
                    <b>Email Address</b> <a class="float-right"><?=$user_info['email']?></a>
                  </li>
                  <!-- <li class="list-group-item">
                    <b>Car Registration Number</b> <a class="float-right"><?=$user_info['username']?></a>
                  </li>
                  <li class="list-group-item">
                    <b>Car Make and Model</b> <a class="float-right"><?=$user_info['brand_model']?></a>
                  </li> -->
                  <li class="list-group-item">
                    <b>Company Name</b> <a class="float-right"><?=$user_info['company']?></a>
                  </li>
                  <li class="list-group-item">
                    <b>Work Number (Area code space)</b> <a class="float-right"><?=$user_info['area_code']?></a>
                  </li>
                  <li class="list-group-item">
                    <b>Mobile No.</b> <a class="float-right"><?=$user_info['phone']?></a>
                  </li>
                  <li class="list-group-item">
                    <b>Address</b> <a class="float-right"><?=$user_info['address']?></a>
                  </li>
                  <li class="list-group-item">
                    <b>State</b> <a class="float-right"><?=$user_info['state_name']?></a>
                  </li>
                  <li class="list-group-item">
                    <b>Gender</b> <a class="float-right"><?=$user_info['gender']==1?'Male':'Female'?></a>
                  </li>
                  <!-- Y-m-d H:i:s -->
                  <li class="list-group-item">
                    <b>Created On</b> <a class="float-right"><?=date("d F, Y H:i A",$userDetails->created_on);?></a>
                  </li>
                  <li class="list-group-item">
                    <b>Last Login</b> <a class="float-right"><?=date("d F, Y H:i A",$userDetails->last_login);?></a>
                  </li>
                </ul>
              </div>

              <div class="card-body box-profile">
                <ul class="list-group list-group-bordered mb-3">
                  <li class="list-group-item text-center">
                    <b>Car Informations</b>
                  </li>
                  <style type="text/css">
                    table,td,th{border-collapse: collapse; border:1px solid rgba(0,0,0,.125);text-align: center;}
                  </style>
                  <table style="">
                    <tr>
                      <th>Sl. No.</th>
                      <th>Car Registration Number</th>
                      <th>Car Make and Model</th>
                      <th>Car Status</th>
                    </tr>
                  <?php foreach ($cars as $key => $car) {?>
                    <tr>
                      <td><?=$key+1?></td>
                      <td><?=$car['reg_no']?></td>
                      <td><?=$car['brand_model']?></td>
                      <td><?=$car['status']==1?'Enable':'Disable'?></td>
                    </tr>
                <?php } ?>
                  </table>
                </ul>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.nav-tabs-custom -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>

