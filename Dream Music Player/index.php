<?php
    session_start();

    $logged = true;
    if (!isset($_SESSION['user_id'])) {
        $logged = false;
    } else {
        include_once 'userStorage.php';
        $stor = new userStorage();
        $user = $stor->findById($_SESSION['user_id']);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
    <div class="container-fluid cont">

        <header class="p-3 text-bg-dark">
            <div class="container">
                <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
                    <a href="/" class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none">
                        <i class="bi bi-collection-play" style="font-size: 2.5rem;"></i>
                        <h4 class="me-5 ms-2">Dream Music Player</h4>  
                    </a>

                    <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
                        <li><a href="#" class="btn btn-outline-info nav-link px-2 text-secondary">Public playlists</a></li>
                        <li><a href="#" class="nav-link px-2 text-white">Private Playlist</a></li>
                
                    </ul>

                    <div class="text-end d-flex flex-row justify-content-center align-items-center">
                        <?php if ($logged) : ?>
                            <h3 class="lead pe-5">Welcome <span class="text-info b"><?= $user['username']?></h3></span>
                            <a href="logout.php" type="button" class="btn btn-outline-danger">Log out</a>
                        <?php else : ?>
                            <a href="login.php" type="button" class="btn btn-outline-light me-2">Login</a>
                            <a href="registration.php" type="button" class="btn btn-warning">Sign-up</a>
                        <?php endif; ?>
                        
                    </div>
                </div>
            </div>
        </header>

        <div class="d-flex flex-row"> 
            <div class="d-flex flex-column flex-shrink-0 p-3 col-2 text-bg-dark" style="height: 100vh; border-top: white 1px solid;">
                <form class="col-12 col-lg-auto mb-3 mb-lg-0 me-lg-3" role="search">
                    <input type="search" class="form-control form-control-dark text-bg-dark" placeholder="Search track..." aria-label="Search">
                </form>

                <span class="text text-center text-secondary mt-2">Filter by</span>
                <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="title" name="title" checked>
                    <label class="form-check-label" for="title">
                        Title
                    </label>
                </div>
                </li>
                <li>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="flexCheckDefault">
                        <label class="form-check-label" for="flexCheckDefault">
                            Author
                        </label>
                    </div>
                </li>
                <li>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="lengthinterval" name="lengthinterval">
                        <label class="form-check-label" for="lengthinterval">
                        Length interval
                        </label>
                    </div>
                </li>
                <li>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="yearinterval" name="yearinterval">
                        <label class="form-check-label" for="yearinterval">
                        Year interval
                        </label>
                    </div>
                </li>
                <li>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="genres" name="genres">
                        <label class="form-check-label" for="genres">
                        Genres
                        </label>
                    </div>
                </li>
                </ul>
            </div>

                
            <div class="container-fluid pb-3">
                <p class="lead text-center pt-2">Welcome to a beta version of </p>
                <div class="d-grid gap-3" style="grid-template-columns: 1fr 1fr 1fr;">
                    <div class="bg-body-tertiary border rounded-3">
                        <br><br><br><br><br><br><br><br><br><br>
                    </div>
                    <div class="bg-body-tertiary border rounded-3">
                        <br><br><br><br><br><br><br><br><br><br>
                        <br><br><br><br><br><br><br><br><br><br>
                    </div>
                    <div class="bg-body-tertiary border rounded-3">
                        <h3 class="text text-center py-3">My lovely shit</h3>
                        <div class="list-group list-group-flush border-bottom scrollarea">
                            <a href="#" class="list-group-item list-group-item-action active py-3 lh-sm" aria-current="true">
                                <div class="d-flex w-100 align-items-center justify-content-between">
                                <strong class="mb-1">List group item heading</strong>
                                <small>Wed</small>
                                </div>
                                <div class="col-10 mb-1 small">Some placeholder content in a paragraph below the heading and date.</div>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action py-3 lh-sm">
                                <div class="d-flex w-100 align-items-center justify-content-between">
                                <strong class="mb-1">List group item heading</strong>
                                <small class="text-body-secondary">Tues</small>
                                </div>
                                <div class="col-10 mb-1 small">Some placeholder content in a paragraph below the heading and date.</div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
       
    </div>
</body>
</html>
