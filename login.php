<?php

  session_start();

  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Invalid request method');
  }

  if (!isset($_POST['username'], $_POST['password'])) {
    exit('Please fill in both username and password');
  }

  if (!is_string($_POST['username']) || !is_string($_POST['password'])) {
    exit('Invalid input type');
  }

  $username = trim($_POST['username']);
  $password = $_POST['password'];

  if ($username === 'hana' && $password === '1234') {
    session_regenerate_id(true);
    $_SESSION['logged_in'] = true;
    $_SESSION['username'] = $username;
    header('Location: protected.php');
    exit();
  } else {
    echo 'Invalid username or password';
  }

?>