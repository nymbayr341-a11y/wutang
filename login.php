<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-4 mx-auto">
        <div class="card p-4 shadow">
            <h3 class="text-center">Admin Login</h3>

            <form method="post">
                <input class="form-control mb-2" type="text" name="username" placeholder="Username">
                <input class="form-control mb-2" type="password" name="password" placeholder="Password">
                <button class="btn btn-primary w-100" name="login">Login</button>
            </form>
        </div>
    </div>
</div>

<?php
if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = md5($_POST['password']);

    $res = $conn->query("SELECT * FROM admin WHERE username='$u' AND password='$p'");
    if($res->num_rows > 0){
        $_SESSION['admin'] = $u;
        header("Location: admin/dashboard.php");
    } else {
        echo "<div class='text-center text-danger'>Алдаа!</div>";
    }
}
?>
</body>
</html>