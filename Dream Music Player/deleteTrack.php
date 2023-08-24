<?php
    session_start();
    
    include_once('userStorage.php');
    include_once('trackStorage.php');
    include_once('playListStorage.php');
    
    if (!isset($_SESSION['user_id']) || (new UserStorage())->findOne(['id' => $_SESSION['user_id']])['isAdmin'] === false) {
        header('location: login.php');
        exit();
    }
    
    $stor = new trackStorage();
    $id = $_GET['id'] ?? -1;

    if ($id == -1) {
        header('location: admin.php');
        exit(); 
    } else {
        //* Delete all playlists that contain this track
        
        $pStor = new playListStorage();
        $playlists = $pStor->findAll();
        foreach ($playlists as $playlist) {
            if (in_array($id, (array)$playlist['tracks'])) {
                $playlist['tracks'] = array_diff($playlist['tracks'], [$id]);
                $pStor->update($playlist['id'], $playlist);
            }
        }
        $stor -> delete($id);
        header('location: admin.php');
    }
?>
