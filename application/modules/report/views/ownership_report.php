<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1.0"> -->
    <title><?=$meta_title?></title>
    <style type="text/css">
      table, td, th {  
        border: 1px solid #ddd;
        text-align: left;
      }

      table {
        border-collapse: collapse;
        width: 100%;
      }

      th, td {
        padding: 8px;
        color: black;
      }
      th{
        text-align: center;
      }
      h1,h2,h3,h4,p{
        margin:0px;
        padding:0px;
      }
      .right{
        text-align: right;
      }
      body {font-family: 'Times New Roman';}
    </style>
</head>
<body>
  <div class="row">
    <h2 style="text-align: center;">Beximco Group</h2>
    <h4 style="text-align: center;">19 Dhanmondi, R/A Rd No. 7, Dhaka 1205</h4>
    <h3 style="text-align: center;"><u>Ownership Report</u></h3>
    <br>
    <p style="text-align: center;">Owner: <b><?=$info['owner_info'][0]['first_name']?></b> </p>
    <p style="text-align: center;">Email: <b><?=$info['owner_info'][0]['email']?></b> </p>
    <p style="text-align: center;  ">Phone: <b><?=$info['owner_info'][0]['phone']?></b> </p>
    <br>

    <table class="table table-bordered col-12">
        <tr>
            <th>#</th>
            <th>Project Name</th>
            <th>UPI</th>
            <th>Ownership</th>
            <th>Land Area</th>
            <th>Owned Property<br>(By Ownership)</th>
            <th>Property Type</th>
            <th>Property Status</th>
        </tr>
        <?php $owned_t=0;$total=0;
        foreach($info['property_info'] as $key => $value){ ?>
        <tr>
            <td><?=++$key?></td>
            <td><?=$value['project_name']?></td>
            <td><?=$value['upi']?></td>
            <td class="right"><?=$value['ownership']?></td>
            <td class="right"><?=number_format($l_size = $value['land_area'],4)?></td>
            <td class="right"><?=number_format($owned = ($value['land_area']*$value['ownership'])/100,4)?></td>
            <td><?=$value['type_name']?></td>
            <td><?=$value['status_name']?></td>
        </tr>
        <?php 
        $total+=$l_size;
        $owned_t+=$owned;
      }?>
        <tr>
          <th colspan="4">Total</th>
          <th class="right"><?=number_format($total,4)?></th>
          <th class="right"><?=number_format($owned_t,4)?></th>
          <th></th>
          <th></th>
        </tr>
    </table>
  </div>
</body>
</html>
