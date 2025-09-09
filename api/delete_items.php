<?php
include '../src/connection.php';
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  $sql = "UPDATE items SET 
        `is_deleted`=1,
        WHERE id = $id";
  $result = $mysqli->query($sql);
  if ($result->num_rows > 0) {
    echo json_encode(['success' => '1']);
  } else {
    echo json_encode(['success' => '0']);
  }
}
