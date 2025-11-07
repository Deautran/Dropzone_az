<?php

include 'models/UserDAO.php';

class AuthController
{
    public function doLogin($param)
    {
        if ($param == '' || $param == '')
        {
            return "Param is not correct!";
        }
        //Call to DAO check email and password
        $userDAO = new UserDAO();
        $verifyAccount = $userDAO->verifyAccount($param['email'], $param['password']);
        if ($verifyAccount) 
        {
            // luu thong tin cau user vua dang nhap vao session
            $_SESSION['user_login_email'] = $param['email'];
            //Login success and redirect to dashboard
           header("Location: index.php?page=dashboard");
           return true;
        }
        header("Location: index.php?page=login");
        return true;
    }
    public function doRegister($param)
    {
        $userDAO = new UserDAO();
        $verifyEmail = $userDAO->verifyEmail($param['email']);
        if ($verifyEmail) {
            //Email da ton tai
            header("Location: index.php?page=register");
            return true;
        }
        //Them moi tai khoan va dieu huong toi man hinh login
        $storeAccount = $userDAO->store($param['email'], $param['password']);
        if ($storeAccount) {
            header("Location: index.php?page=login");
            return true;
        }
        return "500 internal server error!";
    }
}