<?php
    include_once('trackstorage.php');

    $stor = new TrackStorage();
    $tracks = $stor->findAll();

    $itemsPerPage = 5;
    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;

    // Calculate the start and end index of the current page
    $totalItems = count($tracks);
    $totalPages = ceil($totalItems / $itemsPerPage);
    $startIndex = ($page - 1) * $itemsPerPage;
    $endIndex = min($startIndex + $itemsPerPage - 1, $totalItems - 1);

    // Get the items for the current page
    $items = array_slice($tracks, $startIndex, $itemsPerPage);


    for ($i = 1; $i <= $totalPages; $i++) {
        $isActive = ($i === $page) ? "active" : "";
        echo "<a href=\"?page=$i\" class=\"$isActive\">$i</a> ";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <h1>Dream Music Player</h1>
        <h2>Admin</h2>
    
       <div class="tracks">
            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Tracks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($tracks as $track): ?>
                        <tr>
                            <th scope="row"> <?= $track['id']?></th>
                            <td><?= $track['title'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
        </table>
       </div>
       <div class="controls">
            <a href="logout.php" type="button" class="btn btn-outline-danger mx-5">Log out</a>
            <button type="button" class="btn btn-outline-warning mx-5 disabled">Prev</button>
            <button type="button" class="btn btn-outline-primary mx-5 disabled">Next</button>
            <a href="addtrack.php" type="button" class="btn btn-outline-success mx-5">Add new Track</a>
       </div>
    </div>
</body>
</html>