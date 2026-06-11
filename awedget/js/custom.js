//Amount Calculation
function amount_cal(){
   var id_rate = $('#parking_rate_id').val();
   var res = id_rate.split("_");
   var rate_id = res[0];
   var rate = res[1];

   var intime = $('#check_in_datetime').val();
   var outtime = $('#check_out_datetime').val();
   
   var d1 = new Date(intime.replace(/-/g, '/'));
   var d2 = new Date(outtime.replace(/-/g, '/'));

   var diffS = (d2 - d1)/1000; //mili to secound
   if(rate_id == 1 || rate_id == 4 || rate_id == 5){
      var qty = Math.ceil(diffS / 86400); //Daily
   }else if(rate_id == 2){
      var qty = Math.ceil(diffS / 3600); //Hourly
   }else if(rate_id == 3){
      var qty = Math.ceil(diffS / (86400*30)); //Monthly
   }

   if(qty <= 0){
      $('#unit_qty').val(0);
      $('#amount').val(0);
   }else{
      var amount = qty*rate;
      $('#unit_qty').val(qty);
      if(rate_id == 2 && 12 < qty){
         alert('Hourly Package Booking Maximum 12 Hour!');
         $('#check_out_datetime').val($('#check_in_datetime').val());
         $('#unit_qty').val(0);
         $('#amount').val(0);
         return;
      }else if((rate_id == 1 || rate_id == 4 || rate_id == 5) && 3 < qty){
         alert('Advance bookings can be made for the next 3 days.');
         $('#check_out_datetime').val($('#check_in_datetime').val());
         $('#unit_qty').val(0);
         $('#amount').val(0);
         return;
      }
      $('#amount').val(amount);
   }
}

//Token Quantity
function max_quantity(){
   if( 100 < $('#quantity').val()){
      alert('Max Quantity Entry 100.');
      $('#quantity').val('');
   }
}

$('#parking_rate_id').change(function(){
   $('.conditionBoxNone').removeClass('conditionBoxBlock');
   var id_rate = $('#parking_rate_id').val();
   if(id_rate != ''){
      var res = id_rate.split("_");
      var id = res[0];

      $.ajax({
         type: "POST",
         url: hostname +"common/ajax_get_packageCondition/" + id,
         success: function(data){
            $('#check_in_datetime').val(data.cin);
            $('#check_out_datetime').val(data.cout);
            $('.packageCondition').html(data.note);
            $('.conditionBoxNone').addClass('conditionBoxBlock');

            datefunc(data.min,data.max);
         }
      });
   }

   setTimeout(function(){ amount_cal(); }, 1000);
   
});

function bookingSubmitForm(){
   var rate_id = $('#parking_rate_id').val();
   if(rate_id == ''){
      alert('Plsease Select the Park Status.');
      return false;
   }

   var unit = $('#unit_qty').val();
   if(unit <= 0){
      alert('Plsease Check the Check In and Check Out.');//return;
      return false;
   }

   var amount = $('#amount').val();
   if(amount <= 0){
      alert('Plsease Check the Quantity.');//return;
      return false;
   }
   // alert('Hei');
   return true;
};

$('#_booking_submit').click(function(){
   var rate_id = $('#parking_rate_id').val();
   if(rate_id == ''){
      alert('Plsease Select the Park Status.');return;
   }

   var unit = $('#unit_qty').val();
   if(unit <= 0){
      alert('Plsease Check the Check In and Check Out.');return;
   }

   var amount = $('#amount').val();
   if(amount <= 0){
      alert('Plsease Check the Check In, Check Out or Quantity.');return;
   }
});
//district dropdown
$('#division').change(function(){
   $('.distirict_val').addClass('form-control input-sm');
   $(".distirict_val > option").remove();
   var id = $('#division').val();

   $.ajax({
      type: "POST",
      url: hostname +"common/ajax_get_district_by_div/" + id,
      success: function(func_data)
      {
         $.each(func_data,function(id,name)
         {
            var opt = $('<option />');
            opt.val(id);
            opt.text(name);
            $('.distirict_val').append(opt);
         });
      }
   });
});

// Upazila / Thana dropdown
$('#district').change(function(){
   $('.upazila_thana_val').addClass('form-control input-sm');
   $(".upazila_thana_val > option").remove();
   var dis_id = $('#district').val();

   $.ajax({
      type: "POST",
      url: hostname +"common/ajax_get_upa_tha_by_dis/" + dis_id,
      success: function(upazilaThanas)
      {
         $.each(upazilaThanas,function(id,ut_name)
         {
            var opt = $('<option />');
            opt.val(id);
            opt.text(ut_name);
            $('.upazila_thana_val').append(opt);
         });
      }
   });
});

// Sub Reg. and Mouza Dropdown
$('#upazila_thana').change(function(){
   var upa_id = $('#upazila_thana').val();

   // Sub Register
   $('.sub_reg_val').addClass('form-control input-sm');
   $(".sub_reg_val > option").remove();
   $.ajax({
      type: "POST",
      url: hostname +"common/ajax_get_sub_reg_by_upa_id/" + upa_id,
      success: function(res)
      {
         $.each(res,function(id,text)
         {
            var opt = $('<option />');
            opt.val(id);
            opt.text(text);
            $('.sub_reg_val').append(opt);
         });
      }
   });

   // Mouza
   $('.mouza_val').addClass('form-control input-sm');
   $(".mouza_val > option").remove();
   $.ajax({
      type: "POST",
      url: hostname +"common/ajax_get_mouza_by_upa_id/" + upa_id,
      success: function(res)
      {
         $.each(res,function(id,text)
         {
            var opt = $('<option />');
            opt.val(id);
            opt.text(text);
            $('.mouza_val').append(opt);
         });
      }
   });

});

//rack dropdown by kaoser
$('#archive').change(function(){
   $('.rack_val').addClass('form-control input-sm');
   $(".rack_val > option").remove();
   var id = $('#archive').val();
   // alert(id);
   $.ajax({
      type: "POST",
      url: hostname +"common/ajax_get_rack_by_archive/" + id,
      success: function(func_data)
      {
         $.each(func_data,function(id,name)
         {
            var opt = $('<option />');
            opt.val(id);
            opt.text(name);
            $('.rack_val').append(opt);
         });
      }
   });
});


// Ajax File Upload Funciton
function fileUploadAjax(id) {
   //alert(id)
   var property_dir = $('#last_insert_property_id').val();
   var file_data = $('#file_'+id).prop('files')[0];
   var form_data = new FormData();
   form_data.append('file_title', file_data);         

   $.ajax({
      type: 'post',
      url: hostname + 'property/file_upload/'+id+'/'+property_dir, // point to server-side controller method
      contentType: 'application/json',
      dataType: 'json', // what to expect back from the server
      cache: false,
      contentType: false,
      processData: false,
      data: form_data,
      success: function (response) {
         // console.log(response.data);         
         $('#msg'+id).html(response.data); // display success response from the server
         if(response.status){
            $('#progress'+id).show();
         }
      },
      error: function (response) {
         // $('#msg').html(response); // display error response from the server
      },
      xhr: function() {
         var xhr = new window.XMLHttpRequest();
         xhr.upload.addEventListener("progress", function(evt) {
            if (evt.lengthComputable) {
               var percentComplete = evt.loaded / evt.total;
               percentComplete = parseInt(percentComplete * 100);
               $('.progress-bar').css('width',percentComplete+"%");
               $('.progress-bar').html(percentComplete+"%");
               if (percentComplete === 100) {

               }
            }
         }, false);
         return xhr;
      }
   });
}
// Ajax File Remove Funciton
function fileRemoveAjax(id) {
   var path = $('#path_'+id).val();        
   $.ajax({
      type: 'post',
      url: hostname + 'property/fileDelete/'+path,
      // contentType: 'application/json',
      // dataType: 'json',
      // cache: false,
      // contentType: false,
      // processData: false,
      // data: form_data,
      success: function (response) {
         $('#msg'+id).html();
         $('#progress'+id).hide();
      },
   });
}

$('#upi_info').change(function(){
   $("#project_name").empty();
   $("#type_name").empty();
   $("#square_size").empty();
   $("#status_name").empty();
   $("#deed_no").empty();
   $("#deed_date").empty();
   $("#div_name").empty();
   $("#dis_name").empty();
   $("#upa_name").empty();
   $("#qrcode").empty();

   $("#owner_row").empty();
   $("#kd_size").empty();
   var id = $('#upi_info').val();

   $.ajax({
      type: "POST",
      url: hostname +"common/ajax_get_property_by_upi/" + id,
      dataType: 'json',
      success: function(func_data){
         $.each(func_data,function(name,value){
            $("#"+name).append(value);
         });
      }
   });
});

function land_area_check(rowid){
   var total_size = parseFloat($('#total_size_' + rowid).val());
   var sale_size = parseFloat($('#sale_size_' + rowid).val());

   if(total_size < sale_size){
      alert('Sale Size is excess to Total Size.');
      $('#sale_size_' + rowid).val('');
      return;
   }
}

function square_area_check(rowid){
   var old_sq_size = parseFloat($('#old_sq_size').val());
   var sale_sq_size = parseFloat($('#sale_sq_size').val());

   if(old_sq_size < sale_sq_size){
      alert('Sale Square Size is excess to Total Square Size.');
      $('#sale_sq_size').val('');
      return;
   }
}

function ownership_check(){
   var owner_sl = $('#owner_sl').val();
   var i=1;
   var ownership_total = 0;
   for(i=1; i<=owner_sl; i++){
      ownership_total += parseFloat($('#owner_'+i).val());
      if( 100 < ownership_total){
         $('#owner_'+i).val('');
         alert('Ownership is excess to 100%!');
         return;
      }
   }
}


$('#property_type').change(function(){
   $('#square_size_fld').empty();
   $('#square_size_fld').removeClass();
   var property_type =$('#property_type').val();
   if (property_type == '' || property_type == 6) {
      $('#square_size_fld').empty();
   }else{
      $('#square_size_fld').addClass('col-4');
      $('#square_size_fld').append('<div class="form-group"><label>Square Size (Ft)</label><input type="text" name="square_size" id="square_size" class="form-control form-control-sm" style="text-transform: uppercase;"></div>');
   }
})
