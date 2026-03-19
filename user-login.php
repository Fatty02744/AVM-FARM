<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $query = $conn->query("SELECT * FROM users WHERE username='$username' AND password='$password'");

  if ($query->num_rows > 0) {
    $row = $query->fetch_assoc();

    $_SESSION['userid'] = $row['userid'];
    $_SESSION['actype'] = $row['actype'];
    $_SESSION['name'] = $row['firstname'] . ' ' . $row['lastname'];

    header("Location: dashboard.php");
    exit();
  } else {
    echo "<script>alert('Invalid username or password'); window.location='index.php';</script>";
  }
}
?>