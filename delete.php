<?php
include("connection.php");

$id = intval($_GET['id']);
$query = "DELETE FROM form WHERE id = '$id' ";
$data = mysqli_query($conn, $query);

if($data)
{
     echo "<script>alert('Data Deleted')</script>";
    ?>

    <meta http-equiv="refresh" content="0; http://localhost/crud/display.php" />

    <?php
}
else
{
      echo "<script>alert('Failed to Deleted')</script>";
}
?>