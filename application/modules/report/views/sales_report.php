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
      h1,h2,h3,h4{
        margin:0px;
        padding:0px;
      }
      body {font-family: 'Times New Roman';}
    </style>
</head>
<body>
  <div class="row">
    <h2 style="text-align: center; font-weight: bold; ">Beximco Group</h2>
    <h4 style="text-align: center; font-weight: bold; ">19 Dhanmondi, R/A Rd No. 7, Dhaka 1205</h4>
    <h3 style="text-align: center; font-weight: bold; ">Sales Report</h3>
    <p style="text-align: center; ">Date: <?=$info['from_date']?> To <?=$info['to_date']?></p>
    <br>

    <table class="table table-bordered col-12">
        <tr>
            <th rowspan="2">SL No.</th>
            <th rowspan="2">UPI</th>
            <th rowspan="2">Project Name</th>
            <th rowspan="2">Property Type</th>
            <th rowspan="2">Property Status</th>
            <th colspan="2">Land Info. (RS)</th>
            <th rowspan="2">Sales Land Area</th>
            <th rowspan="2">Sales Square Area</th>
            <th rowspan="2">Sales Date</th>
            <!-- <th rowspan="2">Rest Land Area</th>
            <th rowspan="2">Rest Square Area</th> -->
        </tr>
        <tr>
          <td>Khatian</td>
          <td>Dag</td>
        </tr>
        <?php
        $total_l = 0;
        $total_s = 0;
        $total_sl = 0;
        $total_ss = 0;
        foreach($info['info'] as $key => $value){ ?>
        <tr>
            <td><?=++$key?></td>
            <td><?=$value['upi']?></td>
            <td><?=$value['project_name']?></td>
            <td><?=$value['type_name']?></td>
            <td><?=$value['status_name']?></td>
            <td><?=$value['khatian_rs']?></td>
            <td><?=$value['dag_rs']?></td>
            <td style="text-align: right;"><?=$value['sale_land_size']?></td>
            <td style="text-align: right;"><?=$value['sale_square_size']?></td>
            <td><?=$value['sale_date']?></td>
            <!-- <td style="text-align: right;"><?=$value['land_area']?></td>
            <td style="text-align: right;"><?=$value['square_size']?></td> -->
        </tr>
      <?php
        $total_l +=$value['land_area'];
        $total_s +=$value['square_size'];
        $total_sl +=$value['sale_land_size'];
        $total_ss +=$value['sale_square_size'];
      }?>
        <tr>
          <th colspan="7">Total</th>
          <th style="text-align: right;"><?=number_format($total_sl,4)?></th>
          <th style="text-align: right;"><?=number_format($total_ss,4)?></th>
          <th></th>
          <!-- <th style="text-align: right;"><?=number_format($total_l,4)?></th>
          <th style="text-align: right;"><?=number_format($total_s,4)?></th> -->
        </tr>
    </table>
  </div>
</body>
</html>
