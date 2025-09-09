<?php
include '../src/connection.php';
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  $param_id = trim($_GET["id"]);
  $sql = "SELECT * FROM items WHERE is_deleted = 0 AND id = '$param_id'";
  $result = $mysqli->query($sql);
  $data = array();
  while ($row = $result->fetch_assoc()) {
    $data[] = $row;
  }
  echo json_encode($data);
}
