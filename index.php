<?php
/**
 * Get param and check session login
 * 
 * Check page and include for php view file
 */
$page = isset($_GET['page']) ? $_GET['page'] : null;
session_start();
if (is_null($page) && !isset($_SESSION['user'])) {
    include 'views/login.php';
} else {
    // Check page and include view
    switch($page){
        case 'post_login':
            // Call DAO process login
            $param = $_POST;
            include 'controllers/AuthController.php';
            $doLogin = new AuthController();
            $doLogin->doLogin($param);
            break;
        case 'login':
            include 'views/login.php';
            break;
        case 'register':
            include 'views/register.php';
            break;
        case 'post_register':
            $param = $_POST;
            include 'controllers/AuthController.php';
            $doLogin = new AuthController();
            $doLogin->doRegister($param);
        case 'dashboard':
            include 'controllers/DashBoardController.php';
            $dashboardController = new DashBoardController();
            $files = $dashboardController->files();
            include 'views/dashboard.php';
            break;
        case 'upload':
            $file = $_FILES['file'];
            include 'controllers/DashBoardController.php';
            $dashboardController = new DashBoardController();
            $dashboardController->uploadFile($file);
            return '404 page not found';
        case 'download':
            $fileId = $_GET['file_id'];
            include 'controllers/DashBoardController.php';
            $dashboardController = new DashBoardController();
             $dashboardController->downloadFile($fileId);
            break;
        case 'file_delete':
            $fileId = $_GET['file_id'];
            include 'controllers/DashBoardController.php';
            $dashboardController = new DashBoardController();
            $dashboardController->deleteFile($fileId);
            break;
        default:
            return '404 page not found';
    }
}