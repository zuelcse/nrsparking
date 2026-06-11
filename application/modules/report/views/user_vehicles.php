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
    <h3 style="text-align: center;"><u>Booking Report</u></h3>
    <br>

    <table class="table table-bordered col-12">
        <tr>
            <th rowspan="2" style="width: 10px">Sl No.</th>
            <th rowspan="2">First Name</th>
            <th rowspan="2">Surname</th>
            <th rowspan="2">Eemail</th>
            <th colspan="2">Cars Info</th>
        </tr>
        <tr>
          <th style="width:80px !important;">Car No</th>
          <th style="width:180px !important;">Brand Model</th>
        </tr>
        <?php 
          $sl=0;
          foreach ($info as $key=>$row) { 
            $car_cnt = count($row['cars']);
            $car_count = $car_cnt==0?1:$car_cnt;
             $sl++; ?>
        <tr>
          <td rowspan="<?=$car_count?>"><?=$sl?></td>
          <td rowspan="<?=$car_count?>"><?=$row['first_name']?></td>
          <td rowspan="<?=$car_count?>"><?=$row['surname']?></td>
          <td rowspan="<?=$car_count?>"><?=$row['email']?></td>
          <?php if($car_cnt == 0){ ?>
            <td></td>
            <td></td>
          <?php } else{ ?>
          <?php foreach ($row['cars'] as $ke=>$ro) { ?>
            <?php if($ke == 0){ ?>
                <td><?=$ro['cstatus']==0?'(↓) ':''?><?=$ro['reg_no']?></td>
                <td><?=$ro['brand_model']?></td>
              </tr>
            <?php } else{ ?>
              <tr>
                <td><?=$ro['cstatus']==0?'(↓) ':''?><?=$ro['reg_no']?></td>
                <td><?=$ro['brand_model']?></td>
              </tr>
            <?php } ?>
          <?php } ?>
          <?php } ?>
      <?php } ?>
    </table>
  </div>
</body>
</html>
