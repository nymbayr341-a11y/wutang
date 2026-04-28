<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>CMS Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>


<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand">Миний CMS сайт</a>
        <a href="login.php" class="btn btn-outline-light">Admin</a>
    </div>
</nav>

<div class="container mt-4">

    <!-- MENU -->
    <h3>Цэс</h3>
    <ul class="nav mb-4">
        <?php
        $menu = $conn->query("SELECT * FROM menu");
        while($m = $menu->fetch_assoc()){
            echo "<li class='nav-item'><a class='nav-link'>".$m['title']."</a></li>";
        }
        ?>
    </ul>

    <!-- NEWS -->
    <div class="row">
    <?php
    $news = $conn->query("SELECT * FROM news");
    while($n = $news->fetch_assoc()){
    ?>
        <div class="col-md-4">
            <div class="card mb-4 shadow">
                <div class="card-body">
                    <h5 class="card-title"><?= $n['title'] ?></h5>
                    <p class="card-text"><?= substr($n['content'],0,100) ?>...</p>
                </div>
            </div>
        </div>
    <?php } ?>
    </div>

</div>
</body>
</html>