<?php
session_start();
if(!isset($_SESSION['admin'])) die("No Access");
include("../config/db.php");

if(isset($_FILES['file'])){
  $allowed = ['jpg','png','pdf','txt'];
  $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
  if(in_array($ext, $allowed)){
    $newName = bin2hex(random_bytes(8)).".".$ext;
    move_uploaded_file($_FILES['file']['tmp_name'], "../uploads/".$newName);
    $stmt = $conn->prepare("INSERT INTO files (file_name, stored_name) VALUES (?,?)");
    $stmt->bind_param("ss", $_FILES['file']['name'], $newName);
    $stmt->execute();
  }
}

if(isset($_POST['ad'])){
  $stmt = $conn->prepare("UPDATE ads SET ad_code=? WHERE id=1");
  $stmt->bind_param("s", $_POST['ad']);
  $stmt->execute();
}

$files = $conn->query("SELECT * FROM files ORDER BY id DESC");
$ad = $conn->query("SELECT ad_code FROM ads WHERE id=1")->fetch_assoc();
?>

<h2>رفع ملف</h2>
<form method="post" enctype="multipart/form-data">
  <input type="file" name="file">
  <button>رفع</button>
</form>

<h2>الإعلان</h2>
<form method="post">
  <textarea name="ad"><?php echo htmlspecialchars($ad['ad_code']); ?></textarea>
  <button>حفظ</button>
</form>

<h2>الملفات</h2>
<?php while($f = $files->fetch_assoc()){ ?>
  <div>
    <?php echo $f['file_name']; ?>
    | <a href="../download.php?id=<?php echo $f['id']; ?>">رابط</a>
    | <a href="delete.php?id=<?php echo $f['id']; ?>">حذف</a>
  </div>
<?php } ?>