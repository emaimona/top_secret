<?php
    session_start();

    include_once('trackStorage.php');
    include_once('userStorage.php');
    include_once('playListStorage.php');

    if (!isset($_SESSION['user_id'])) {
        header('location: index.php');
        exit();
    }

    $id = $_GET['id'] ?? '';
    $stor = new playListStorage();
    $tStor = new trackStorage();
    
    if ($id === '' || !($playlist = $stor->findById($id)) || $playlist['created_by'] !== (new UserStorage())->findOne(['id' => $_SESSION['user_id']])['username']) {
        header('location: index.php');
        exit();
    }

    $tracks = (new TrackStorage())->findAll();
    
    $name = $_POST['name'] ?? $playlist['name'];
    $public = $_POST['public'] ?? $playlist['public'];
    $public = filter_var($public, FILTER_VALIDATE_BOOLEAN);

    $errors = [];
    $isPost = true;
    if ($_POST) {
        $public = filter_var($_POST['public'] ?? false, FILTER_VALIDATE_BOOLEAN);

        $isPost = false;

        if (!$name) {
            $errors['name'] = 'Name is required';
        }

        if (!$errors) {
            $stor = new PlaylistStorage();
            
            $SelectedTracks = [];
            foreach ($tracks as $track) {
                if (isset($_POST['track-' . $track['id']])) {
                    $SelectedTracks[] = intval($track['id']);
                }
            }
            $stor->update($playlist['id'], [
                'id' => $playlist['id'],
                'name' => $name,
                'public' => $public,
                'created_by' => $playlist['created_by'],
                'tracks' => $SelectedTracks
            ]);
            header('location: playlistdetail?id=' . $playlist['id'] .'.php');
            
        }
    }


    function getIsChecked($id) {
        global $playlist, $isPost;
        // echo "checked";
        if ($isPost && in_array(intval($id), (array)$playlist['tracks'])) {
            return "checked";
        } else if (isset($_POST['track-' . $id])) {
            return "checked";
        }
        // echo "not checked";
        return '';
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Playlist</title>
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
                <h2 class="fs-1 ">New Playlist</h2>
            </div>
        </div>

        <div class="form std-forms addtrack-form my-5">
            <form action="editplaylist.php?id=<?= $playlist['id'] ?>" method="POST" class="w-100" novalidate>
                <div class="col-md-4">
                    <label for="title" class="form-label">Name</label>
                    <input type="text" class="form-control <?= ($errors['name'] ?? '') ? "is-invalid" : "" ?>" id="name" value="<?= $name ?? ''?>" name="name">
                    <div class="invalid-feedback <?= ($errors['name'] ?? '') ? "" : "d-none" ?>">
                        <?= $errors['name'] ?>
                    </div>
                </div>

                <div class="col-md-4 mt-3 form-check">
                    <input type="checkbox" style="min-width: unset;" class="form-check-input mt-1 mx-1" id="public" <?= ($public ?? true)  ? "checked" : ""?> name="public">
                    <label for="public" class="form-check-label ms-1" style="min-width: unset;"> Public</label>
                </div>

                <div class="col-md-4 mt-3 form-check">
                    <div class="bg-body-tertiary border rounded-3">
                            <h3 class="text text-center py-3">Select tracks</h3>

                            <div class="tracks-container" style="height: 70vh; overflow-y: auto;">
                                <div class="list-group list-group-flush border-bottom scrollarea">
                                    <?php foreach($tracks as $track) : ?>
                                        <label class="list-group-item list-group-item-action py-3 lh-sm">
                                            <div class="d-flex w-100 align-items-center justify-content-between">
                                                <input type="checkbox" style="min-width: unset;" class="form-check-input mx-1" id="track-<?= $track['id'] ?>" name="track-<?= $track['id'] ?>"  <?= getIsChecked($track['id']) ?>>
                                                <strong class="mb-1"><?= $track['title'] ?></strong>
                                                <small class="text-body-secondary"><?= $track['artist'] ?></small>
                                            </div>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                </div>       
              

                <div class="controls mt-5 mx-auto text-center">
                    <a href="playlistdetail.php?id=<?= $playlist['id'] ?>" type="button" class="btn btn-outline-danger">Go back </a>
                    <button class="btn btn-outline-success ms-5"  type="submit">Update Playlist</button>
                </div>
            </form>
        </div>
       
    </div>
</body>
</html>
