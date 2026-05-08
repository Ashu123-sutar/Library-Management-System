<?php
include '../../../webpages/db-connect.php';

if (isset($_POST['id'])) {

  $id = $_POST['id'];

  $query = "SELECT * FROM issuebook WHERE id = '$id'";
  $result = mysqli_query($con, $query);

  $row = mysqli_fetch_assoc($result);

  echo json_encode($row);
}
?>
