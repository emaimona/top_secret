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
        } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Email must be valid";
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
                $errors['username'] = 'User already exists';
            } else {
                $stor->add([
                    'id' => $username,
                    'username' => $username,
                    'email' => $email,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'isAdmin' => false
                ]);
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
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
    <div class="container">
        <div class="px-4 my-3 text-center">
            <i class="bi bi-collection-play" style="font-size: 4.5rem;"></i>
            <h1 class="display-5 fw-bold text-body-emphasis">Dream Music Player</h1>
            <div class="col-lg-6 mx-auto">        
                <h2 class="fs-1 ">Registration</h2>
            </div>
        </div>
    
        <div class="form registration-form std-forms">
            <form action="registration.php" method="POST" class="" novalidate>
                
                <div class="col-md-4">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-group has-validation">
                        <input type="text" class="form-control <?= ($errors['username'] ?? '') ? "is-invalid" : "" ?> " id="username" aria-describedby="inputGroupPrepend3 validationServerUsernameFeedback" name="username" value="<?= $username ?? ' ' ?>">
                        <div id="usernameFeedback" class="invalid-feedback <?= ($errors['username'] ?? '') ? "" : "d-none" ?>">
                            <?= $errors['username'] ?? '' ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control <?= ($errors['email'] ?? '') ? "is-invalid" : "" ?> " id="email" name="email" value="<?= $email ?? ''?>">
                    <div class="invalid-feedback <?= ($errors['email'] ?? '') ? "" : "d-none" ?>">
                        <?= $errors['email'] ?>
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control <?= ($errors['password'] ?? '') ? "is-invalid" : "" ?>" id="password" name="password" value="<?= $password ?? ''?>">
                    <div class="invalid-feedback <?= ($errors['password'] ?? '') ? "" : "d-none" ?>">
                        <?= $errors['password'] ?> 
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <label for="password" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control <?= ($errors['cpassword'] ?? '') ? "is-invalid" : "" ?>" id="cpassword" name="cpassword" value="<?= $cpassword ?? ''?>" value="<?= $cpassword ?? ''?>">
                    <div class="invalid-feedback <?= ($errors['cpassword'] ?? '') ? "" : "d-none" ?>">
                        <?= $errors['cpassword'] ?>
                    </div>
                </div>


                <div class="col-12 mt-3 controls">
                    <a href="login.php" type="button" class="btn btn-outline-danger ms-5">Go back</a>
                    <button class="btn btn-primary ms-3" type="submit">Register</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>