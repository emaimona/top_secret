<?php
    session_start();

    include_once('trackStorage.php');
    include_once('userStorage.php');
    $stor = new TrackStorage();

    $id = $_GET['id'] ?? -1;
    $track = [];
    
    if (!isset($_SESSION['user_id']) || (new UserStorage())->findOne(['id' => $_SESSION['user_id']])['isAdmin'] === false) {
        header('location: login.php');
        exit();
    }
    
    if ($id == -1 || !$track = $stor->findById($id)) {
        header('location: admin.php');
        exit();
    }
    
    $title = $track['title'];
    $artist = $track['artist'];
    $length = $track['length'];
    $year = $track['year'];
    $genres = implode(",", (array)$track['genres']);

    $errors = [];
    if ($_POST) {
        $title = $_POST['title'] ?? '';
        $artist = $_POST['artist'] ?? '';
        $length = $_POST['length'] ?? '';
        $year = $_POST['year'] ?? '';
        $genres = $_POST['genres'] ?? '';

        if (!$title) {
            $errors['title'] = 'Title is required';
        }
        if (!$artist) {
            $errors['artist'] = 'Artist is required';
        }
        if ($length === "") {
            $errors['length'] = 'Length is required';
        } else if (filter_var($length, FILTER_VALIDATE_INT) === false) {
            $errors['length'] = "Length must be valid";
        } else if ($length <= 0) {
            $errors['length'] = "Length must be positive";
        }

        if ($year === "") {
            $errors['year'] = 'Year is required';
        } else if (filter_var($year, FILTER_VALIDATE_INT) === false) {
            $errors['year'] = "Year must be valid";
        } else if ($year <= 0) {
            $errors['year'] = "Year must be positive";
        }

        if (!$genres) {
            $errors['genres'] = 'Genres is required';
        }

        if (!$errors) {
            $stor->update($id, [
                'id' => $id,
                'title' => $title,
                'artist' => $artist,
                'length' => $length,
                'year' => $year,
                'genres' => $genres
            ]);

            header('location: admin.php');
            exit();
            
        }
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
    <div class="container">
        <div class="px-4 my-3 text-center">
            <i class="bi bi-collection-play" style="font-size: 4.5rem;"></i>
            <h1 class="display-5 fw-bold text-body-emphasis">Dream Music Player</h1>
            <div class="col-lg-6 mx-auto">        
                <h2 class="fs-1 ">Edit Track</h2>
            </div>
        </div>

        <div class="form std-forms addtrack-form">
            <form action="edittrack.php?id=<?=$id?>" method="POST" class="w-100" novalidate>
                <div class="col-md-4">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control <?= ($errors['title'] ?? '') ? "is-invalid" : "" ?>" id="title" value="<?= $title ?? ''?>" name="title">
                    <div class="invalid-feedback <?= ($errors['title'] ?? '') ? "" : "d-none" ?>">
                        <?= $errors['title'] ?>
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <label for="Artist" class="form-label">Artist</label>
                    <input type="text" class="form-control <?= ($errors['artist'] ?? '') ? "is-invalid" : "" ?>" id="artist" value="<?= $artist ?? ''?>" name="artist">
                    <div class="invalid-feedback <?= ($errors['artist'] ?? '') ? "" : "d-none" ?>">
                        <?= $errors['artist'] ?>
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <label for="length" class="form-label">Length</label>
                    <input type="number" class="form-control <?= ($errors['length'] ?? '') ? "is-invalid" : "" ?>" id="length" value="<?= $length ?? ''?>" name="length">
                    <div class="invalid-feedback <?= ($errors['length'] ?? '') ? "" : "d-none" ?>">
                        <?= $errors['length'] ?>
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <label for="year" class="form-label">Year</label>
                    <input type="number" class="form-control <?= ($errors['year'] ?? '') ? "is-invalid" : "" ?>" id="year" value="<?= $year ?? ''?>" name="year">
                    <div class="invalid-feedback <?= ($errors['year'] ?? '') ? "" : "d-none" ?>">
                        <?= $errors['year'] ?>
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <label for="year" class="form-label">Genres as a comma-separated list</label>
                    <textarea class="form-control <?= ($errors['genres'] ?? '') ? "is-invalid" : "" ?>" name="genres"  rows="8" placeholder="Pop,Reggae"><?= $genres ?? ''?></textarea>
                    <div class="invalid-feedback <?= ($errors['genres'] ?? '') ? "" : "d-none" ?>">
                        <?= $errors['genres'] ?>
                    </div>
                </div>
              

                <div class="controls mt-5 mx-auto text-center">
                     <a href="admin.php" type="button" class="btn btn-outline-danger">Go back</a>
                     <button class="btn btn-outline-success ms-5"  type="submit">Save Track</button>
                </div>
            </form>
        </div>
       
    </div>
</body>
</html>
