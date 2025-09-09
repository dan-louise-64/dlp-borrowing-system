<?php
include '../src/connection.php';
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  $item_name = $_REQUEST['itemName'];
  $dlp_no = $_REQUEST['itemDLP'];
  $description = $_REQUEST['itemDescription'];
  $status = $_REQUEST['itemStatus'];
  $sql = "UPDATE items SET 
        `item_name`='$item_name', 
        `dlp_no`='$dlp_no',
        `description`='$description',
        `status`='$status',
        WHERE id = $id";
  $result = $mysqli->query($sql);
  if ($result->num_rows > 0) {
    echo json_encode(['success' => '1']);
  } else {
    echo json_encode(['success' => '0']);
  }
}
