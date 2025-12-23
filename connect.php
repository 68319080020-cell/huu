<?php
  $host = "localhost";
  $user = "root";
  $pass = "";
  $db   = "cns68";

  $con = mysqli_connect($host, $user, $pass, $db);

  if (!$con) {
      die("<div style='color:red; text-align:center;'>❌ เชื่อมต่อฐานข้อมูลล้มเหลว: " . mysqli_connect_error() . "</div>");
  }

  mysqli_set_charset($con, "utf8mb4");
?>