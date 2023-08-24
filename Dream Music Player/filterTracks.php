<?php
    session_start();

    include_once 'userStorage.php';
    include_once 'trackStorage.php';
    include_once 'playListStorage.php';
    
    $search = $_GET['search'] ?? '';
    $artist = $_GET['artist'] ?? '';
    $title = $_GET['title'] ?? '';
    $length = $_GET['length'] ?? '';
    $year = $_GET['year'] ?? '';
    $genres = $_GET['genres'] ?? '';
    $p = $_GET['p'] ?? 0; //* is public ?
    $pid = $_GET['pid'] ?? 0; //* playlist id

    
    $searchParams = [];
    if ($artist !== '')
        $searchParams['artist'] = $artist;
    if ($title !== '')
        $searchParams['title'] = $title;
    if ($length !== '')
        $searchParams['length'] = $length;
    if ($year !== '')
        $searchParams['year'] = $year;
    if ($genres !== '')
        $searchParams['genres'] = $genres; 


    function matches($track) {
        global $searchParams, $search;

        foreach ($searchParams as $key => $value) {
            if ($key == 'genres') {
                foreach ((array)$track[$key] as $genre) {
                    if (strpos(strtolower($genre), strtolower($search)) !== false)
                        return true;
                }
            } else if (strpos(strtolower($track[$key]), strtolower($search)) !== false)
                return true;
        }
        return false;
    }

    $uStor = new userStorage();
    $pStor = new playListStorage();
    $tStor = new trackStorage();

    if ($p == 1 && !isset($_SESSION['user_id'])) {
        echo json_encode([]);
        exit();
    }

    if ($p == 0) {
        $selectedPlaylist = $pStor->findAll(['public' => true]);
    } else if (isset($_SESSION['user_id'])) {
        $user = $uStor->findById($_SESSION['user_id']);
        $selectedPlaylist = $pStor->findAll(['public' => false, 'created_by' => $user['username']]);
    }

    if (!key_exists($pid, $selectedPlaylist)) {
        echo json_encode([]);
        exit();
    }
        

    $tracks = $tStor->findAll();
    $tracksToShow = [];
    foreach ($tracks as $t) {
        if (in_array(intval($t['id']), (array)$selectedPlaylist[$pid]['tracks'])) {
            if ($search == '' || matches($t))
                $tracksToShow[$t['id']] = [
                    'id' => $t['id'],
                    'artist' => $t['artist'],
                    'title' => $t['title']
                ];
        }
    }

    echo json_encode(array_unique($tracksToShow, SORT_REGULAR), JSON_PRETTY_PRINT);
?>
