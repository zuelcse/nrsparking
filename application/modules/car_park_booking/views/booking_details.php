<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?=$meta_title?></title>
    <!-- Favicon -->
    <link rel="icon" type="image/ico" href="<?=base_url()?>awedget/img/mini_logo.png"/>
    <style type="text/css">
      table, td, th {border: 1px solid #ddd; text-align: left;}
      table {border-collapse: collapse;width: 100%;}
      th, td {padding: 2px;color: black;}
      th{text-align: right;}
      td{text-align: left;}
      h3,h4,h5{text-align: center; margin:0px; padding:0px; font-weight: bold;}
      body {font-family: 'Times New Roman';}
    </style>
</head>
<body>
  <div style="width: 450px;margin: 0 auto;">
    <h3><?=$this->lang->line('domain_title')?></h3>
    <h5><?=$this->lang->line('domain_location_address')?></h5>
    <br>
    <h4><?=$meta_title?></h4>
    <br>
    <table style="margin: 0 auto;">
      <tr>
        <th colspan="3" style="text-align: center;"><h3>Information</h3></th>
      </tr>
      <tr>
        <th>Token</th>
        <td>:</td>
        <td><?=$details_info->token_no?></td>
      </tr>
      <tr>
        <th>Name</th>
        <td>:</td>
        <td><?=$details_info->first_name?></td>
      </tr>
      <tr>
        <th>Email</th>
        <td>:</td>
        <td><?=$details_info->email?></td>
      </tr>
      <tr>
        <th>Car Registration Number</th>
        <td>:</td>
        <td><?=$details_info->reg_no?></td>
      </tr>
      <tr>
        <th>Car Model</th>
        <td>:</td>
        <td><?=$details_info->brand_model?></td>
      </tr>
      <tr>
        <th>Park Status</th>
        <td>:</td>
        <td><?=$details_info->title?></td>
      </tr>
      <tr>
        <th>Rate (AUD)</th>
        <td>:</td>
        <td><?=$details_info->rate?></td>
      </tr>
      <tr>
        <th>Booking Quantity</th>
        <td>:</td>
        <td><?=$details_info->unit_qty?></td>
      </tr>
      <tr>
        <th>Amount (AUD)</th>
        <td>:</td>
        <td><?=$details_info->amount?></td>
      </tr>
      <tr>
        <th>Booking Date Time</th>
        <td>:</td>
        <td><?=$details_info->created?></td>
      </tr>
      <tr>
        <th>Check In (Date/Time)</th>
        <td>:</td>
        <td><?=$details_info->check_in_datetime?></td>
      </tr>
      <tr>
        <th>Check Out (Date/Time)</th>
        <td>:</td>
        <td><?=$details_info->check_out_datetime?></td>
      </tr>
    </table>
    <p style="text-align: right; font-size: 8px;"> Print Date Time: <?=date('Y-m-d h:i:s A')?></p>
  </div>
</body>
</html>
