<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>لوحة تحكم الأدمن</title>
  <style>
    body { font-family: sans-serif; background:#f9f9f9; padding:20px; }
    h1 { text-align:center; }
    .gallery {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 15px;
      margin-top:20px;
    }
    .gallery img { width: 100%; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.2); }
    .top-bar { text-align:right; margin-bottom:20px; }
    .btn { background:#d9534f; color:white; padding:8px 14px; border:none; border-radius:6px; cursor:pointer; }
  </style>
</head>
<body>
  <div class="top-bar">
    <form action="logout.php" method="post">
      <button class="btn">تسجيل الخروج</button>
    </form>
  </div>
  <h1>📂 صور المستندات (لوحة الأدمن)</h1>
  <div class="gallery" id="gallery"></div>

  <script>
    async function loadImages() {
      try {
        const res = await fetch("list.php"); 
        const files = await res.json();
        const gallery = document.getElementById("gallery");
        gallery.innerHTML = "";
        files.forEach(file => {
          const img = document.createElement("img");
          img.src = "uploads/" + file;
          gallery.appendChild(img);
        });
      } catch (err) {
        console.error("خطأ في تحميل الصور:", err);
      }
    }
    loadImages();
  </script>
</body>
</html>
