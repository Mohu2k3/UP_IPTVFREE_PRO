<?php
session_start();
$USER = "admin";
$PASS = "123456";
if($_POST){
  if($_POST['user'] === $USER && $_POST['pass'] === $PASS){
    $_SESSION['admin'] = true;
    header("Location: dashboard.php");
    exit;
  }
}
?>
<form method="post">
  <input name="user" placeholder="username">
  <input type="password" name="pass" placeholder="password">
  <button>Login</button>
</form>