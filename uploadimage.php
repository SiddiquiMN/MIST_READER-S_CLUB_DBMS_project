<?php
// Legacy upload scratch script cleaned for PHP 8 compatibility.
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['uploadfilesub']) && isset($_FILES['uploadfile'])) {
    $file = $_FILES['uploadfile'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    if ($file['error'] === UPLOAD_ERR_OK && in_array($ext, $allowed, true)) {
        $folder = __DIR__ . '/Uploads/';
        if (!is_dir($folder)) {
            mkdir($folder, 0775, true);
        }
        $target = $folder . basename($file['name']);
        if (move_uploaded_file($file['tmp_name'], $target)) {
            $message = 'Image uploaded successfully.';
        }
    } else {
        $message = 'Please select a valid image file (jpg, jpeg, png, webp).';
    }
}
?>
<!DOCTYPE html>
<html>
<body>
<?php if ($message !== ''): ?>
  <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<form action="" method="post" enctype="multipart/form-data">
  <input type="file" name="uploadfile" required />
  <input type="submit" name="uploadfilesub" value="upload" />
</form>
</body>
</html>
