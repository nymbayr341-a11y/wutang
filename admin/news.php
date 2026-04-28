<?php include '../config.php'; ?>

<h2>Мэдээ</h2>

<form method="post">
    <input name="title" class="form-control mb-2" placeholder="Гарчиг">
    <textarea name="content" class="form-control mb-2"></textarea>
    <button name="add" class="btn btn-primary">Нэмэх</button>
</form>

<div class="row">
<?php
$res = $conn->query("SELECT * FROM news");
while($r = $res->fetch_assoc()){
?>
<div class="col-md-4">
    <div class="card p-3 mb-3">
        <h5><?= $r['title'] ?></h5>
        <p><?= substr($r['content'],0,80) ?></p>
        <a href="?del=<?= $r['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
    </div>
</div>
<?php } ?>
</div>

<?php
if(isset($_POST['add'])){
    $conn->query("INSERT INTO news(title, content) VALUES('{$_POST['title']}','{$_POST['content']}')");
}
if(isset($_GET['del'])){
    $conn->query("DELETE FROM news WHERE id=".$_GET['del']);
    header("Location: news.php");
}
?>