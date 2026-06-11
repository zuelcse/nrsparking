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
    <h3 style="text-align: center; font-weight: bold; ">Project Wise Report</h3>
    <br>

    <table class="table table-bordered col-12">
        <tr>
            <th>#</th>
            <th>Project Name</th>
            <th>UPI</th>
            <th>Property Type</th>
            <th>Property Status</th>
            <th>Land Area</th>
        </tr>
        <?php $total_l = 0; foreach($info as $key => $value){ ?>
        <tr>
            <td><?=++$key?></td>
            <td><?=$value['project_name']?></td>
            <td><?=$value['upi']?></td>
            <td><?=$value['type_name']?></td>
            <td><?=$value['status_name']?></td>
            <td style="text-align: right;"><?=$value['land_area']?></td>
        </tr>
        <?php $total_l +=$value['land_area']; }?>
        <tr>
          <th colspan="5">Total</th>
          <th style="text-align: right;"><?=number_format($total_l,4)?></th>
        </tr>
    </table>
  </div>
</body>
</html>
