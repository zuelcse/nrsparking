<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title> <?=$this->lang->line('domain_title')?> | <?=$meta_title?> </title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?=base_url()?>awedget/plugins/fontawesome-free/css/all.min.css">    
    <!-- Favicon -->
    <link rel="icon" type="image/ico" href="<?=base_url()?>awedget/img/mini_logo.png"/>
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bbootstrap 4 -->
    <link rel="stylesheet" href="<?=base_url()?>awedget/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="<?=base_url()?>awedget/plugins/select2/css/select2.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="<?=base_url()?>awedget/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- JQVMap -->
    <link rel="stylesheet" href="<?=base_url()?>awedget/plugins/jqvmap/jqvmap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?=base_url()?>awedget/css/adminlte.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="<?=base_url()?>awedget/plugins/datatables-bs4/css/dataTables.bootstrap4.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="<?=base_url()?>awedget/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <link rel="stylesheet" href="<?=base_url()?>awedget/plugins/daterangepicker/daterangepicker.css">
    <!-- summernote -->
    <link rel="stylesheet" href="<?=base_url()?>awedget/plugins/summernote/summernote-bs4.css">
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

    <!-- jQuery -->
   <script src="<?=base_url()?>awedget/plugins/jquery/jquery.min.js"></script>
   <script src="<?=base_url()?>awedget/plugins/jquery-validation/dist/jquery.validate.js"></script>
   <script src="<?=base_url()?>awedget/plugins/chart.js/Chart.min.js"></script>
   <script src="<?=base_url()?>awedget/plugins/flot/jquery.flot.js"></script>

   <script type="text/javascript">var hostname='<?php echo base_url();?>';</script>
    <!-- Custom Style -->
    <link rel="stylesheet" href="<?=base_url()?>awedget/css/wizard.css">
    <link rel="stylesheet" href="<?=base_url()?>awedget/css/custom.css">
</head>

<body class="hold-transition sidebar-mini layout-fixed" onload="startTime()">
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
                </li>
                <!-- <li class="nav-item d-none d-sm-inline-block">
               <a href="index3.html" class="nav-link">Home</a>
               </li>
               <li class="nav-item d-none d-sm-inline-block">
               <a href="#" class="nav-link">Contact</a>
               </li> -->
            </ul>
            <!-- SEARCH FORM -->
            <!-- <form class="form-inline ml-3">
            <div class="input-group input-group-sm">
               <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
               <div class="input-group-append">
                  <button class="btn btn-navbar" type="submit"><i class="fas fa-search"></i></button>
               </div>
            </div>
            </form> -->
            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <!-- Messages Dropdown Menu -->
                <!-- <li class="nav-item dropdown">
               <a class="nav-link" data-toggle="dropdown" href="#">
                  <i class="far fa-comments"></i>
                  <span class="badge badge-danger navbar-badge">3</span>
               </a>
               <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                  <a href="#" class="dropdown-item">
                     <div class="media">
                        <img src="<?=base_url()?>awedget/img/user1-128x128.jpg" alt="User Avatar" class="img-size-50 mr-3 img-circle">
                        <div class="media-body">
                        <h3 class="dropdown-item-title">
                        Brad Diesel
                        <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>
                        </h3>
                        <p class="text-sm">Call me whenever you can...</p>
                        <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                     </div>
                     </div>
                  </a>
                  <div class="dropdown-divider"></div>
                  <a href="#" class="dropdown-item">
                     <div class="media">
                        <img src="<?=base_url()?>awedget/img/user8-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
                        <div class="media-body">
                         <h3 class="dropdown-item-title">
                              John Pierce
                              <span class="float-right text-sm text-muted"><i class="fas fa-star"></i></span>
                         </h3>
                         <p class="text-sm">I got your message bro</p>
                         <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                       </div>
                     </div>
                  </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                  <div class="media">
                    <img src="<?=base_url()?>awedget/img/user3-128x128.jpg" alt="User Avatar" class="img-size-50 img-circle mr-3">
                    <div class="media-body">
                      <h3 class="dropdown-item-title">
                        Nora Silvester
                        <span class="float-right text-sm text-warning"><i class="fas fa-star"></i></span>
                      </h3>
                      <p class="text-sm">The subject goes here</p>
                      <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                    </div>
                  </div>
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item dropdown-footer">See All Messages</a>
               </div>
               </li> -->
                <!-- Notifications Dropdown Menu -->
                <!-- <li class="nav-item dropdown">
               <a class="nav-link" data-toggle="dropdown" href="#">
                 <i class="far fa-bell"></i>
                 <span class="badge badge-warning navbar-badge">15</span>
               </a>
               <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                 <span class="dropdown-item dropdown-header">15 Notifications</span>
                 <div class="dropdown-divider"></div>
                 <a href="#" class="dropdown-item">
                   <i class="fas fa-envelope mr-2"></i> 4 new messages
                   <span class="float-right text-muted text-sm">3 mins</span>
                 </a>
                 <div class="dropdown-divider"></div>
                 <a href="#" class="dropdown-item">
                   <i class="fas fa-users mr-2"></i> 8 friend requests
                   <span class="float-right text-muted text-sm">12 hours</span>
                 </a>
                 <div class="dropdown-divider"></div>
                 <a href="#" class="dropdown-item">
                   <i class="fas fa-file mr-2"></i> 3 new reports
                   <span class="float-right text-muted text-sm">2 days</span>
                 </a>
                 <div class="dropdown-divider"></div>
                 <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
               </div>
               </li> -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                     <b><?=$userDetails->first_name?> (<?=$userDetails->user_group_description;?>)</b>  
                     <img src="<?=base_url()?>awedget/img/default-profile-img.png" class="img-circle" alt="User Image" style="max-height: 30px;">
                    </a>
                    <!-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                  <div class="image">
                     <img src="<?=base_url()?>awedget/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
                  </div>
                  <div class="info">
                     <a href="#" class="d-block">Alexander Pierce</a>
                  </div>
               </div> -->

                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                     <a href="<?=base_url('my_profile')?>" class="dropdown-item">
                    My Profile
                   <span class="float-right text-muted text-sm"><i class="fas fa-user mr-2"></i></span>
                 </a>
                 <div class="dropdown-divider"></div>
                     <a href="<?=base_url('my_profile/change_password')?>" class="dropdown-item">
                    Change Password
                   <span class="float-right text-muted text-sm"><i class="fas fa-envelope mr-2"></i></span>
                 </a>
                 <div class="dropdown-divider"></div>
                 <a href="<?=base_url('logout')?>" class="dropdown-item">
                    Logout
                   <span class="float-right text-muted text-sm"><i class="fas fa-sign-out-alt mr-2"></i></span>
                 </a>
                    </div>
                </li>
                <!-- <li class="nav-item">
               <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#">
                 <i class="fas fa-th-large"></i>
               </a>
               </li> -->
            </ul>
        </nav>
        <!-- /.navbar -->
        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="<?=base_url('dashboard')?>" class="brand-link align-center text-center">
                <!-- <img src="<?=base_url()?>awedget/img/logo.png" alt="Mysoftheaven Logo" class="brand-image elevation-3" style="width: 130px;"> -->
                <span class="brand-text font-weight-bold" ><?=$this->lang->line('domain_title')?> Admin</span>
            </a>
            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
                        <!-- Add icons to the links using the .nav-icon class
                     with font-awesome or any other icon font library -->
                        <li class="nav-item">
                            <a href="<?=base_url('dashboard')?>" class="nav-link <?=active_menu_class('dashboard')?>">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p> Dashboard </p>
                            </a>
                        </li>

                        <?php //if ($this->ion_auth->in_group(array('admin', 'members', 'viewer', 'checker', 'maker'))){ ?>
                        <?php //} ?>

                        <?php //if ($this->ion_auth->in_group(array('user'))){ ?>
                        <!-- <li class="nav-item has-treeview <?=active_menu_open('car_park_booking')?>">
                            <a href="<?=base_url('car_park_booking')?>" class="nav-link <?=active_menu_class('car_park_booking')?>">
                                <i class="nav-icon fas fa-car"></i>
                                <p> Car Park Booking </p>
                            </a>
                        </li> -->
                        <li class="nav-item has-treeview <?=active_menu_open('car_park_booking')?>">
                            <a href="#" class="nav-link <?=active_menu_class('car_park_booking')?>">
                                <i class="nav-icon fas fa-car"></i>
                                <p> <i class="fas fa-angle-left right"></i> Car Park Booking </p>
                            </a>
                            <ul class="nav nav-treeview">
                              <?php if ($this->ion_auth->in_group(array('user','staff'))){ ?>
                                <li class="nav-item">
                                    <a href="<?=base_url('car_park_booking/booking')?>"
                                        class="nav-link <?=active_menu_method('booking')?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Booking</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?=base_url('car_park_booking/booking_list_self')?>" class="nav-link <?=active_menu_method('booking_list_self')?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Booking History (Self)</p>
                                    </a>
                                </li>
                              <?php } ?>
                              <?php if ($this->ion_auth->in_group(array('admin','manager'))){ ?>
                                <li class="nav-item">
                                    <a href="<?=base_url('car_park_booking/booking_list')?>" class="nav-link <?=active_menu_method('booking_list')?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Booking History</p>
                                    </a>
                                </li>
                              <?php } ?>
                                
                            </ul>
                        </li>
                        <?php //} ?>

                        <?php if ($this->ion_auth->in_group(array('admin','manager'))){ ?>
                        <li class="nav-item has-treeview <?=active_menu_open('report')?>">
                            <a href="<?=base_url('report')?>" class="nav-link <?=active_menu_class('report')?>">
                                <i class="nav-icon fas fa-flag-checkered"></i>
                                <p> Reports </p>
                            </a>
                        </li>
                        <?php } ?>

                        <?php if ($this->ion_auth->in_group(array('admin','manager'))){ ?>
                        <li class="nav-item has-treeview <?=active_menu_open('manage_user')?>">
                            <a href="#" class="nav-link <?=active_menu_class('manage_user')?>">
                                <i class="nav-icon fas fa-users"></i>
                                <p> <i class="fas fa-angle-left right"></i> Manage Users </p>
                            </a>
                            <ul class="nav nav-treeview">
                              <?php if ($this->ion_auth->in_group(array('admin'))){ ?>
                                <li class="nav-item">
                                    <a href="<?=base_url('manage_user/create_user')?>"
                                        class="nav-link <?=active_menu_method('create_user')?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Add User</p>
                                    </a>
                                </li>
                              <?php } ?>
                                <li class="nav-item">
                                    <a href="<?=base_url('manage_user/user_list')?>" class="nav-link <?=active_menu_method('user_list')?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Users</p>
                                    </a>
                                </li>
                                
                            </ul>
                        </li>

                        <li class="nav-item has-treeview <?=active_menu_open('settings')?>">
                            <a href="#" class="nav-link <?=active_menu_class('settings')?>" >
                                <i class="nav-icon fas fa-cogs"></i>
                                <p>
                                    <i class="fas fa-angle-left right"></i>
                                    Settings
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="<?=base_url()?>settings/car_parking_qty" class="nav-link <?=active_menu_method('car_parking_qty')?> <?=active_menu_method('car_parking_qty_edit')?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Car Parking Quantity</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?=base_url()?>settings/parking_rate" class="nav-link <?=active_menu_method('parking_rate')?> <?=active_menu_method('parking_rate_edit')?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Parking Rate</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?=base_url()?>settings/token" class="nav-link <?=active_menu_method('token')?> <?=active_menu_method('token_add')?>  <?=active_menu_method('token_edit')?>  <?=active_menu_method('token_edit_csv')?> <?=active_menu_method('token_edit_range')?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Token</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?=base_url()?>settings/blog" class="nav-link <?=active_menu_method('blog')?> <?=active_menu_method('token_add')?>  <?=active_menu_method('token_edit')?>  <?=active_menu_method('token_edit_csv')?> <?=active_menu_method('token_edit_range')?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Blog</p>
                                    </a>
                                </li>
                                
                                <?php /*
                                <li class="nav-item">
                                    <a href="<?=base_url('manage_user/create_group')?>" class="nav-link <?=active_menu_method('create_group')?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Add Group</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?=base_url('manage_user/groups')?>" class="nav-link <?=active_menu_method('groups')?>">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Groups</p>
                                    </a>
                                </li>
                                */ ?>
                            </ul>
                        </li>
                        <?php } ?>
                        <?php if ($this->ion_auth->in_group(array('user','staff'))){ ?>
                        <li class="nav-item has-treeview <?=active_menu_open('mycars')?>">
                            <a href="<?=base_url('mycars')?>" class="nav-link <?=active_menu_class('mycars')?>">
                                <i class="nav-icon fas fa-car"></i>
                                <p> My Cars </p>
                            </a>
                        </li>
                        <?php } ?>

                        <li class="nav-item">
                            <a href="<?=base_url()?>logout" class="nav-link">
                                <i class="nav-icon fas fa-sign-out-alt"></i>
                                <p>
                                    <i class="fas fa-sign-out-alt text-danger right"></i>
                                    Logout
                                </p>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>
        <!-- Content Wrapper. Contains page content BODY Information -->
        <div class="content-wrapper">