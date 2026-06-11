
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Users</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?=base_url()?>">Home</a></li>
              <li class="breadcrumb-item active">User</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

      <div class="container-fluid">
        <!-- SELECT2 EXAMPLE -->
        <div class="card card-success">
          <div class="card-header">
            <h3 class="card-title">User Information</h3>
            <div class="card-tools">
              <!-- <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button> -->
            </div>
             <!-- <div id="infoMessage"><?php echo $message; ?></div> -->
          </div>
            <?php if($this->session->flashdata('success')):?>
                <div class="alert alert-success">
                   <a class="close" data-dismiss="alert">&times;</a>
                   <?php echo $this->session->flashdata('success');?>
                </div>
             <?php endif; ?>
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md-12">
                <table id="example1" class="text-center table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <!--<th>Note</th>-->
                    <th>Roles</th>
                    <?php if ($this->ion_auth->in_group(array('admin'))){ ?>
                    <th>Action</th>
                    <?php } ?>
                  </tr>
                  </thead>
                  <tbody>
                <?php $i=0; foreach($users as $val){?>
                  <tr>
                    <td><?=++$i?></td>
                    <td><?=$val['first_name']?></td>
                    <td><?=$val['username']?></td>
                    <td><?=$val['email']?></td>
                    <td><?=$val['phone']?></td>
                    <!--<td><?=$val['note']?></td>-->
                    <td>
                      <?php foreach($val['roles'] as $rl){ ?>
                      <a class="btn btn-success btn-sm" href="javascript:"><?=$rl['description']?></a>
                      <?php }?>
                    </td>
                    <?php if ($this->ion_auth->in_group(array('admin'))){ ?>
                    <td>
                      <?php if ($this->ion_auth->in_group(array('admin')) AND $val['active'] == 0){ ?>
                         <a class="btn btn-success btn-sm" title="Activation mail re-send!" href="<?=base_url()?>manage_user/activationresend/<?=$val['id']?>" onclick="return confirm('Are you want to send again the activation mail?');"><i class="fas fa-paper-plane"></i> Re-Send</a>
                         <a class="btn btn-danger btn-sm"  title="Manually Activated!" href="<?=base_url()?>manage_user/manual_activated/<?=$val['id']?>" onclick="return confirm('Are you sure you want to manually activated this User?');"><i class="fas fa-check"></i> </a>
                      <?php } ?>
                      <a class="btn btn-info btn-sm"  title="Cars Details!" href="<?=base_url()?>manage_user/cars/<?=$val['id']?>"><i class="nav-icon fas fa-car"></i></a>
                      <a class="btn btn-info btn-sm"  title="Edit the user information!" href="<?=base_url()?>manage_user/edit_user/<?=$val['id']?>">Edit</a>
                      <?php if ($this->ion_auth->in_group(array('admin'))){ ?>
                         <a class="btn btn-warning btn-sm"  title="Change the status with <?=$val['active']==1?"Disable":"Enable"?>" href="<?=base_url()?>manage_user/user_enable_disable/<?=$val['id']?>" onclick='return confirm("Are you sure you want to <?=$val['active']==1?"Disable":"Enable"?> this user?");'><i class="fas fa-toggle-<?=$val['active']==1?"off":"on"?>"></i> <?=$val['active']==1?"Enabled":"Disabled"?></a>

                         <a class="btn btn-danger btn-sm"  title="Delete the user permanently!" href="<?=base_url()?>manage_user/delete/<?=$val['id']?>" onclick="return confirm('Are you sure you want to delete this User?');"><i class="fas fa-trash"></i> Delete</a>
                      <?php } ?>
                      <!-- <a class="btn btn-danger" href="javascript:">Delete</a> -->
                    </td>
                    <?php } ?>
                  </tr>
                <?php }?>
                </tbody>
                </table>
              </div>
              <!-- /.col -->
            </div>
            <!-- /.row -->
          </div>
          <!-- /.card-body -->
        </div>
      </div><!-- /.container-fluid -->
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