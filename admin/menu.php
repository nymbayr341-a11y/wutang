<?php include '../config.php'; ?>

<h2>Цэс</h2>

<form method="post">
    <input name="title" class="form-control w-25 d-inline" placeholder="Цэс нэр">
    <button name="add" class="btn btn-success">Нэмэх</button>
</form>

<table class="table mt-3">
<tr><th>ID</th><th>Нэр</th><th>Action</th></tr>

<?php
$res = $conn->query("SELECT * FROM menu");
while($r = $res->fetch_assoc()){
    echo "<tr>
    <td>{$r['id']}</td>
    <td>{$r['title']}</td>
    <td><a class='btn btn-danger btn-sm' href='?del={$r['id']}'>Delete</a></td>
    </tr>";
}
?>

</table>

<?php
if(isset($_POST['add'])){
    $conn->query("INSERT INTO menu(title) VALUES('{$_POST['title']}')");
}
if(isset($_GET['del'])){
    $conn->query("DELETE FROM menu WHERE id=".$_GET['del']);
    header("Location: menu.php");
}
?>