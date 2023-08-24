<?php
    session_start();
    include_once('trackStorage.php');
    include_once('userStorage.php');

    $id = $_GET['id'] ?? '';
    $stor = new TrackStorage();
    $track = $stor->findById($id);
    $isAdmin = false;

    if ($id === '' || !$track) {
        header('location: admin.php');
        exit();
    }

    if (isset($_SESSION['user_id']) && (new UserStorage())->findOne(['id' => $_SESSION['user_id']])['isAdmin'] === true) {
        $isAdmin = true;
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Detail</title>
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
                <h2>Track Details</h2>
            </div>
        </div>
    
        <div class="container px-4">
            <i class="bi bi-music-note-list" style="font-size: 2rem;"></i>
            <h3 class="fs-2 text-body-emphasis"><?= $track['title'] ?></h3>
            <p class="fs-5 text-muted"><b>Artist:</b> <?= $track['artist'] ?></p>
            <p class="fs-5 text-muted"><b>Length:</b> <?= $track['length'] ?></p>
            <p class="fs-5 text-muted"><b>Year:</b> <?= $track['year'] ?></p>
            <p class="fs-5 text-muted"><b>Genres:</b> <?= implode(" , ", (array)$track['genres']) ?></p>
       </div>

       <div class="controls mt-5">
            <a href="<?= $isAdmin ? "admin.php" : "index.php"?>" type="button" class="btn btn-outline-danger ms-5">Go back</a>
            <?php if($isAdmin): ?>
                <a href="deletetrack.php?id=<?= $track['id']?>" type="button" class="btn btn-outline-warning mx-3">Delete</a>
                <a href="edittrack.php?id=<?= $track['id']?>" type="button" class="btn btn-outline-success mx-3">Edit</a>
            <?php endif; ?>
       </div>
    </div>

</body>
</html>
