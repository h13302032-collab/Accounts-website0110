<?php
if (!empty($_FILES["file"]["tmp_name"])) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $fileName = time() . ".jpg";
    $targetFile = $targetDir . $fileName;
    if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
        echo "تم الحفظ";
    } else {
        http_response_code(500);
        echo "فشل الحفظ";
    }
}
?>
