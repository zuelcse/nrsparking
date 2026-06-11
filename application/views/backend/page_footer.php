  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer text-center">
    <strong>Copyright &copy; <?=date('Y')?> <a target="_blank" href="https://appandweb.com.au">App and Website Pty Ltd</a>.</strong>
    All rights reserved.
    <div class="float-right"  style="font-size: 20px; color: red;">
      <!-- <b id="timeShow"></b> -->
      <div id="timeShow" style=" color:red;"></div>
    </div>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery UI 1.11.4 -->
   <script src="<?=base_url()?>awedget/plugins/jquery-ui/jquery-ui.min.js"></script>
   <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="<?=base_url()?>awedget/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- Select2 -->
<script src="<?=base_url()?>awedget/plugins/select2/js/select2.full.min.js"></script>
<!-- ChartJS -->
<script src="<?=base_url()?>awedget/plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="<?=base_url()?>awedget/plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="<?=base_url()?>awedget/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="<?=base_url()?>awedget/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="<?=base_url()?>awedget/plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="<?=base_url()?>awedget/plugins/moment/moment.min.js"></script>
<script src="<?=base_url()?>awedget/plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?=base_url()?>awedget/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="<?=base_url()?>awedget/plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="<?=base_url()?>awedget/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>

<!-- DataTables -->
<script src="<?=base_url()?>awedget/plugins/datatables/jquery.dataTables.js"></script>
<script src="<?=base_url()?>awedget/plugins/datatables-bs4/js/dataTables.bootstrap4.js"></script>

<!-- AdminLTE App -->
<script src="<?=base_url()?>awedget/js/adminlte.js"></script>

<?php if ($this->router->fetch_class('dashboard') == 'dashboard') {?>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="<?=base_url()?>awedget/js/pages/dashboard.js"></script>
<?php }?>

<!-- AdminLTE for demo purposes -->
<script src="<?=base_url()?>awedget/js/demo.js"></script>
<script src="<?=base_url();?>awedget/js/custom.js"></script>
<script type="text/javascript">
  function copyToClipboard() {
    var aux = document.createElement("input");
    aux.setAttribute("value", "print screen disabled!");      
    document.body.appendChild(aux);
    aux.select();
    document.execCommand("copy");
    // Remove it from the body
    document.body.removeChild(aux);
    alert("Print screen disabled!");
  }
  $(window).keyup(function(e){
    if(e.keyCode == 44){
      copyToClipboard();
    }
  });

  // Time Show in footer, onload="startTime()" in body Tag 
  // ZuelAli, +8801738051123, zuel.cse@gmail.com
  function startTime() {
    var today = new Date();
    var y = today.getFullYear();
    var m = today.getMonth();
    var d = today.getDate();
    var h = today.getHours();
    var i = today.getMinutes();
    var s = today.getSeconds();
    m = checkTime(m);
    d = checkTime(d);
    var i = checkTime(i);
    var s = checkTime(s);
    var ap = aP(h);
    var th = tH(h);
    document.getElementById('timeShow').innerHTML =
    y + "-" + m + "-" + d + " "+ th + ":" + i + ":" + s + " " + ap;
    var t = setTimeout(startTime, 1000);
  }
  function checkTime(i) {
    if (i < 10) {i = "0" + i};  // add zero in front of numbers < 10
    return i;
  }
  function tH(x){ if(x==0){ x=12; } return (x>12)?x-=12:x; }
  function aP(i){ return (i>11)?'PM':'AM'; }
</script>

</body>
</html>
