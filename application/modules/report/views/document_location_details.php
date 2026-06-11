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
    <h3 style="text-align: center; font-weight: bold; ">Document Location (Details) Report</h3>
    <br>

    <table class="table table-bordered col-12">
        <tr>
            <th rowspan="2">#</th>
            <th rowspan="2">UPI</th>
            <th rowspan="2">Project Name</th>
            <th rowspan="2">Property Type</th>
            <th rowspan="2">Property Status</th>
            <th colspan="2">Origin Location</th>
            <th colspan="2">Copy Location</th>
        </tr>
        <tr>
          <td>Bank</td>
          <td>Archive Center</td>
          <td>Bank</td>
          <td>Archive Center</td>
        </tr>
        <?php foreach($info as $key => $value){ ?>
        <tr>
            <td><?=++$key?></td>
            <td><?=$value->upi?></td>
            <td><?=$value->project_name?></td>
            <td><?=$value->type_name?></td>
            <td><?=$value->status_name?></td>
            <?php if($value->original_document_type == 1){
              $bank_origin = $value->original_bank_name.', '.$value->original_branch_name;
              $archive_origin = '---';
            }else{
              $bank_origin = '---';
              $archive_origin = $value->original_archive_center;//.', '.$value->original_rack_name.', '.$value->original_shelf_name.', '.$value->original_box_name;
            } ?>
            <td><?=$bank_origin?></td>
            <td><?=$archive_origin?></td>
            <?php if($value->original_document_type == 1){
              $bank_copy = $value->copy_bank_name.', '.$value->copy_branch_name;
              $archive_copy = '---';
            }else{
              $bank_copy = '---';
              $archive_copy = $value->copy_archive_center;//.', '.$value->copy_rack_name.', '.$value->copy_shelf_name.', '.$value->copy_box_name;
            } ?>
            <td><?=$bank_copy?></td>
            <td><?=$archive_copy?></td>
        </tr>
        <?php }?>
    </table>
  </div>
</body>
</html>
