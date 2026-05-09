<?php
$servername = "localhost";
$username = "root";
$password = "";
$db_name = "petshop_management";

// Create connection
$conn = new mysqli($servername, $username, $password, $db_name);

if (!$conn) {
  echo "doesn't connect";
} else {
  $sql = "INSERT INTO login (username,password) VALUES('$_POST[username]','$_POST[password]')";
  if (mysqli_query($conn, $sql)) {
    echo "<script>location.href='home.html'</script>";
  } else {
    echo "error";
  }
}
