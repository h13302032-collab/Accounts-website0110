<?php
session_start();

// بيانات الدخول (ممكن تعدلها)
$admin_user = "admin";
$admin_pass = "123456";

// تحقق من البيانات
if ($_POST['username'] === $admin_user && $_POST['password'] === $admin_pass) {
    $_SESSION['admin'] = true;
    header("Location: admin.php");
    exit;
} else {
    echo "<p style='color:red;text-align:center;'>بيانات الدخول غير صحيحة</p>";
    echo "<p style='text-align:center;'><a href='login.html'>🔙 الرجوع</a></p>";
}
?>
