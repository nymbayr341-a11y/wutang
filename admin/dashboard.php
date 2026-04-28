<?php include '../config.php';
if(!isset($_SESSION['admin'])) header("Location: ../login.php");
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="bg-dark text-white p-3" style="width:200px; height:100vh;">
        <h4>Admin</h4>
        <a href="menu.php" class="text-white d-block">Цэс</a>
        <a href="news.php" class="text-white d-block">Мэдээ</a>
        <a href="../logout.php" class="text-danger d-block">Гарах</a>
    </div>

    <!-- CONTENT -->
    <div class="p-4">
        <h2>Dashboard</h2>
        <p>Тавтай морил!</p>
    </div>

</div>

</body>
</html>