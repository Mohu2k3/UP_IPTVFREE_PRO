<?php
session_start();
if(!isset($_SESSION['admin'])) die("No Access");
include("../config/db.php");

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT stored_name FROM files WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();

if($res){
  unlink("../uploads/".$res['stored_name']);
  $stmt = $conn->prepare("DELETE FROM files WHERE id=?");
  $stmt->bind_param("i",$id);
  $stmt->execute();
}

header("Location: dashboard.php");
