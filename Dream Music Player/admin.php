<?php
    session_start();

    include_once('trackStorage.php');
    include_once('userStorage.php');

    if (!isset($_SESSION['user_id']) || (new UserStorage())->findOne(['id' => $_SESSION['user_id']])['isAdmin'] === false) {
        header('location: login.php');
        exit();
    }
    

    $stor = new TrackStorage();
    $tracks = $stor->findAll();

    $itemsPerPage = 8;
    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;

    if ($page < 1)
        $page = 1;

    // Calculate the start and end index of the current page
    $totalItems = count($tracks);
    $totalPages = ceil($totalItems / $itemsPerPage);
    $startIndex = ($page - 1) * $itemsPerPage;
    $endIndex = min($startIndex + $itemsPerPage - 1, $totalItems - 1);

    // Get the items for the current page
    $items = array_slice($tracks, $startIndex, $itemsPerPage);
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
                <h2 class="fs-1 text-primary">Administration</h2>
            </div>
        </div>
    
       <div class="tracks my-5">
            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Tracks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($items as $track): ?>
                        <tr>
                            <th scope="row">
                                <a class="track-link" href="trackdetail.php?id=<?= $track['id'] ?>"><?= $track['id']?></a>
                            </th>
                            <td> 
                                <a class="track-link" href="trackdetail.php?id=<?= $track['id'] ?>"><?= $track['title'] ?></a>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                </tbody>
        </table>
       </div>
       <div class="controls">
            <a href="logout.php" type="button" class="btn btn-outline-danger mx-5">Log out</a>
            <a href="?page=<?= $page - 1 ?>" type="button" class="btn btn-outline-warning mx-5 <?= $page == 1 ? "disabled": ""?>">Prev</a>
            <a href="?page=<?= $page + 1 ?>" type="button" class="btn btn-outline-primary mx-5 <?= $page == $totalPages ? "disabled": ""?>">Next</button>
            <a href="addtrack.php" type="button" class="btn btn-outline-success mx-5">Add new Track</a>
       </div>
    </div>
</body>
</html>