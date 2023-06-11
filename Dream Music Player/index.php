<?php
    session_start();
    include_once 'userStorage.php';
    include_once 'trackStorage.php';
    include_once 'playListStorage.php';
    
    //* p = 0 -> private, p = 1 -> public
    //* pid = playlist id

    $p = $_GET['pid'] ?? 0;
    $pid = $_GET['pid'] ?? 0;

    $uStor = new userStorage();
    $pStor = new playListStorage();
    $tStor = new trackStorage();

    $logged = true;
    $isPublic = true;
    $user = "";
    
    if (!isset($_SESSION['user_id'])) {
        $logged = false;
    } else {
        $user = $uStor->findById($_SESSION['user_id']);
        $isPublic = ($p = $_GET['p'] ?? 0) == 0 ? true : false;
    }

    $publicPlaylists = $pStor->findAll(['public' => true]);
    $privatePlaylists = $pStor->findAll(['public' => false, 'created_by' => $user['username']]);

    $curPlaylist = [];
    $selectedPlaylist = [];

    if (!$isPublic && count($privatePlaylists) > 0) {
        if (array_key_exists($pid, $privatePlaylists)) {
            $curPlaylist = $privatePlaylists[$pid];
        } else {
            $curPlaylist = $privatePlaylists[$pid = array_key_first($privatePlaylists)];
        }
        $selectedPlaylist = $privatePlaylists;
    } else if (array_key_exists($pid, $publicPlaylists)) {
        $curPlaylist = $publicPlaylists[$pid];
        $selectedPlaylist = $publicPlaylists;
    } else {
        $curPlaylist = $publicPlaylists[$pid = array_key_first($publicPlaylists)];
        $selectedPlaylist = $publicPlaylists;
    }

    $tracks = $tStor->findAll();
    $tracksToShow = [];
    foreach ($tracks as $t) {
        if (in_array(intval($t['id']), (array)$selectedPlaylist[$pid]['tracks'])) {
            $tracksToShow[$t['id']] = $t;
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
    <div class="container-fluid cont">

        <header class="p-3 text-bg-dark">
            <div class="container">
                <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
                    <a href="/" class="d-flex align-items-center mb-2 mb-lg-0 text-white text-decoration-none">
                        <i class="bi bi-collection-play" style="font-size: 2.5rem;"></i>
                        <h4 class="me-5 ms-2">Dream Music Player</h4>  
                    </a>

                    <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
                       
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
                <p class="lead text-center pt-2">Welcome to a beta version of Dream Music Player. 
                    <br>Start of by selecting a playlist, public or private using the arrows (only if logged in), 
                    <br>browse through the tracks, create new playlists and enjoy!
                </p>
                <div class="d-grid gap-3" style="grid-template-columns: 1fr 1fr 1fr;">
                    <div class="bg-body-tertiary border rounded-3">
                        
                    <h3 class="text text-center py-3"> 
                        <?php if($logged):?>
                            <a href="?p=<?= $isPublic ? "1" : "0"?>"> <i class="bi bi-caret-left-fill"></i></a> 
                        <?php endif; ?>
                        <?= $isPublic ? "Public" : "Private" ?> Playlist(s) 
                        <?php if($logged):?>
                            <a href="?p=<?= $isPublic ? "1" : "0"?>"> <i class="bi bi-caret-right-fill"></i></a> 
                        <?php endif; ?> 
                    </h3>
                            <?php if (!$isPublic && count($privatePlaylists) == 0) : ?>
                                <p class="text text-center">You do not have any private playlists, a public one was automatically selected, Please create one!</p>
                            <?php else : ?>
                                <div class="playlist-container" style="height: 70vh; overflow-y: auto;">
                                    <div class="list-group list-group-flush border-bottom scrollarea">
                                        <?php foreach($selectedPlaylist as $playlist) : ?>
                                            <a id="<?= $playlist['id'] == $pid ? "clicked-playlist-link" : ""?>" href="?p=<?=$p?>&pid=<?= $playlist['id']?>" class="list-group-item list-group-item-action py-3 lh-sm <?= $playlist['id'] == $pid ? "active" : "" ?>">
                                                <div class="d-flex w-100 align-items-center justify-content-between">
                                                    <strong class="mb-1"><?= $playlist['name'] ?></strong>
                                                </div>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                    </div>
                    <div class="bg-body-tertiary border rounded-3">
                        <h3 class="text text-center py-3">All tracks</h3>

                        <div class="tracks-container" style="height: 70vh; overflow-y: auto;">
                            <div class="list-group list-group-flush border-bottom scrollarea">
                                <?php foreach($tracksToShow as $track) : ?>
                                    <a href="trackdetail.php?id=<?= $track['id'] ?>" class="list-group-item list-group-item-action py-3 lh-sm">
                                        <div class="d-flex w-100 align-items-center justify-content-between">
                                            <strong class="mb-1"><?= $track['title'] ?></strong>
                                            <small class="text-body-secondary"><?= $track['artist'] ?></small>
                                        </div>
                                        <!-- <div class="col-10 mb-1 small"> tracks</div> -->
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>


                    </div>
                    <div class="bg-body-tertiary border rounded-3">
                        <div class="container px-4 py-4">
                            <i class="bi bi-play-circle" style="font-size: 2.5rem;"></i>
                            <h3 class="fs-2 text-body-emphasis"><?= $curPlaylist['name'] ?></h3>
                            <p class="fs-5 m-0 text-muted"><b>Creator:</b> <?= $curPlaylist['created_by'] ?></p>
                            <p class="fs-5 text-muted"><b>Number of tracks:</b> <?= count($curPlaylist['tracks']) ?></p>

                            <div class="col-12 text-center d-block">
                                <a href="playlistdetail.php?id=<?= $curPlaylist['id']?>" type="button" class="d-block btn btn-outline-warning mx-5">View Details</a> <br>
                                <?php if($logged):?>
                                    <a href="newplaylist.php" type="button" class="d-block btn btn-outline-success mx-5">New Playlist</a>
                                <?php endif; ?>
                            </div>
                    </div>
                </div>
            </div>

        </div>
       
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // Find the clicked link in the DOM
            var clickedLink = document.getElementById("clicked-playlist-link");

            var playlistContainer = document.querySelector(".playlist-container");

            // Scroll the playlist container to show the clicked link
            playlistContainer.scrollTop = clickedLink.offsetTop - 290;
        });
    </script>

</body>
</html>
