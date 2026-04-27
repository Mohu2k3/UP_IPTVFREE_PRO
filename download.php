<?php
include("config/db.php");
$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM files WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$file = $stmt->get_result()->fetch_assoc();

$ad = $conn->query("SELECT ad_code FROM ads WHERE id=1")->fetch_assoc();

if(!$file){
  die("File not found");
}
?>

<h2>تحميل الملف</h2>
<div><?php echo $ad['ad_code']; ?></div>

<a href="uploads/<?php echo $file['stored_name']; ?>" download>
  <button>تحميل</button>
</a>