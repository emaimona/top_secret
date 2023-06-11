<?php
    session_start();
    
    include_once('userStorage.php');
    include_once('trackStorage.php');
    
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
        $stor -> delete($id);
        header('location: admin.php');
    }
?>