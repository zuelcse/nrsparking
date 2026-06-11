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
    <h2 style="text-align: center;"><?=$this->lang->line('domain_title')?></h2>
    <h4 style="text-align: center;"><?=$this->lang->line('domain_location_address')?></h4>
    <h3 style="text-align: center;"><u>Booking Status from <?=$from_date?> to <?=$to_date?></u></h3>
    <br>

    <table class="table table-bordered col-12">
        <tr>
            <th style="width: 10px">Sl No.</th>
            <th>Token No.</th>
            <th>Name</th>
            <th>Car Reg. Num.</th>
            <th>Date</th>
            <th>Parking Title</th>
            <th>Amount (AUD)</th>
            <th>Payment</th>
            <th>Arrive</th>
            <th>Release</th>
        </tr>
        <?php 
          $sl=0;
          $total=0;
          foreach ($info as $row) { 
             $sl++; ?>
        <tr>
          <td><?=$sl?></td>
          <td><?=$row->token_no?></td>
          <td><?=$row->first_name.' '.$row->last_name?></td>
          <td><?=$row->reg_no?></td>
          <td><?=date('Y-m-d',strtotime($row->check_in_datetime))?></td>
          <td><?=$row->title?></td>
          <td><?=$row->amount?></td>
          <td><?=empty($row->token_no)?'-':'√'?></td>
          <td><?= $row->status >= 1 ?'√':'-'?></td>
          <td><?= $row->status == 2 ?'√':'-'?></td>
        </tr>
      <?php 
      $total += $row->amount;
    } ?>
        <tr>
          <th colspan="6">Total</th>
          <th class="right">
            <?=number_format($total)?>
          </th>
          <th></th>
          <th></th>
          <th></th>
        </tr>
    </table>
  </div>
</body>
</html>
