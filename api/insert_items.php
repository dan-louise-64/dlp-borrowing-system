<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="refresh" content="0;url=../items.php" />
  <title>DLP System - Insert Items</title>
</head>

<body>
  Please Wait...
  <?php
  include '../src/connection.php';
  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item_name = $_REQUEST['itemName'];
    $dlp_no = $_REQUEST['itemDLP'];
    $description = $_REQUEST['itemDescription'];
    $status = "Available";
    $is_deleted = 0;
    $sql = "Insert into `items`(`item_name`, `dlp_no`, `description`, `status`, `is_deleted`) 
                        VALUES ('$item_name', '$dlp_no', '$description', '$status', '$is_deleted')";
    $result = $mysqli->query($sql);
    if ($result) {
      echo json_encode(['success' => '1']);
    } else {
      echo json_encode(['success' => '0']);
    }
  }
  ?>
</body>

</html>




// $sql = "Insert into `items`(`item_name`, `dlp_no`, `description`, `status`, `is_deleted`) VALUES ('$item_name', '$dlp_no', '$description', '$status', '$is_deleted')";