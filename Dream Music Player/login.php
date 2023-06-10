<?php
    session_start();
    if (isset($_SESSION['user_id'])) {
        header('location: index.php');
        exit();
    }

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $error = false;
    if ($_POST) {
        include_once 'userStorage.php';
        $stor = new UserStorage();
     
        $user = $stor->findOne(['username' => $username]);
        if (!$user) {
            $error = true;
        } else {

            //* password_verify($password, $user['password'])
            if ($password == $user['password']) {
                $_SESSION['user_id'] = $user['id'];
                if ($user['isAdmin'])
                    header('location: admin.php');
                else 
                    header('location: index.php');
                exit();
            } else {
                $error = true;
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <h1>Dream Music Player</h1>
        <h2>Login</h2>
    
        <div class="form">
            <form method="post" action="login.php" novalidate>
                <div class="col-md-4">
                <label for="username" class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text" id="inputGroupPrepend3">@</span>
                        <input type="text" class="form-control" id="username" name="username">
                    </div>
                </div>
                <div class="col-md-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password">
                </div> 
                <br>
                <div class="col-md-4 alert alert-danger <?= !$error ? "d-none" : "d-block"?>" role="alert">
                    Username or Password are incorrect!
                </div>
                <br>
                <a href="registration.php" type="button" class="btn btn-warning">Sign-up</a>
                <input type="submit" class="btn btn-primary" value="Login">
            </form>
        </div>
    </div>
</body>
</html>