<?php
    session_start();
    include_once('trackStorage.php');
    include_once('userStorage.php');
    include_once('playListStorage.php');

    $id = $_GET['id'] ?? '';
    $stor = new playListStorage();
    $tStor = new trackStorage();
    
    if ($id === '' || !($playlist = $stor->findById($id))) {
        header('location: index.php');
        exit();
    }
    
    $logged = false;

    if (isset($_SESSION['user_id'])) {
        $logged = true;
    }

    $tracks = $tStor->findAll();
    $TotalPlayingTime = 0;
    $Styles = [];
    foreach ($tracks as $t) {
        if (in_array(intval($t['id']), $playlist['tracks'])) {
            $TotalPlayingTime += intval($t['length']);
            $Styles = array_merge((array)$t['genres'], $Styles);
        }
    }
    $Styles = array_unique($Styles);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Playlist Details</title>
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
                <h2>Playlist Details</h2>
            </div>
        </div>
    
        <div class="container px-4">
            <i class="bi bi-play-circle" style="font-size: 2.5rem;"></i>
            <h3 class="fs-2 text-body-emphasis"><?= $playlist['name'] ?></h3>
            <p class="fs-5 text-muted"><b>Creator:</b> <?= $playlist['created_by'] ?></p>
            <p class="fs-5 text-muted"><b>Number of tracks:</b> <?= count($playlist['tracks']) ?></p>
            <p class="fs-5 text-muted"><b>Total playing time:</b> <?= $TotalPlayingTime ?> seconds</p>
            <p class="fs-5 text-muted"><b>Styles:</b> <?= implode(', ' , (array)$Styles) ?></p>
       </div>

       <div class="controls mt-5">
            <a href="index.php" type="button" class="btn btn-outline-danger ms-5">Go back</a>
            <?php if($logged && $playlist['created_by'] === (new userStorage)->findById($_SESSION['user_id'])['username']) : ?>
                <a href="editplaylist.php?id=<?= $playlist['id'] ?>" type="button" class="btn btn-outline-warning ms-5">Edit Playlist</a>
            <?php endif; ?>
       </div>
    </div>

</body>
</html>
