<?php

    include_once('userStorage.php');
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $cpassword = $_POST['cpassword'] ?? '';

    $errors = [];
    if ($_POST) {
        if (!$username) {
            $errors['username'] = 'Username is required';
        }
        if (!$email) {
            $errors['email'] = 'Email is required';
        }
        if (!$password) {
            $errors['password'] = 'Password is required';
        }
        if (!$cpassword) {
            $errors['cpassword'] = 'Confirm password is required';
        }
        if ($password !== $cpassword) {
            $errors['cpassword'] = 'Passwords mismatch';
        }

        if (!$errors) {
            $stor = new UserStorage();
            $user = $stor->findOne(['username' => $username]);
            if ($user) {
                $errors['email'] = 'Email already exists';
            } else {

                header('location: login.php');
                exit();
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
    <title>Registration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <h1>Dream Music Player</h1>
        <h2>Registration</h2>
    
        <div class="form">
            <form action="registration.php" method="POST" class="" novalidate>
                
                <div class="col-md-4">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-group has-validation">
                        <span class="input-group-text" id="inputGroupPrepend3">@</span>
                        <input type="text" class="form-control is-invalid" id="username" aria-describedby="inputGroupPrepend3 validationServerUsernameFeedback" name="username" value="<?= $username ?? ''?>">
                        <div id="usernameFeedback" class="invalid-feedback">
                            Please choose a username.
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control is-valid" id="email" value="" name="email" value="<?= $email ?? ''?>">
                    <div class="valid-feedback">
                    Looks good!
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control is-valid" id="password" value="" name="password" value="<?= $password ?? ''?>">
                    <div class="valid-feedback">
                    Looks good!
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control is-invalid" id="password" value="" name="cpassword" value="<?= $cpassword ?? ''?>">
                    <div class="invalid-feedback">
                    Passwords mismatch!
                    </div>
                </div>


                <div class="col-12">
                    <button class="btn btn-primary" type="submit">Register</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>