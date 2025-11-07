<?php

include 'ConnectDB.php';

class UserDAO
{
    private $connectDB;
    public function __construct()
    {
        $con = new ConnectDB();
        $this->connectDB = $con->connector();
    }
    
    public function verifyAccount($email, $password)
    {
        $sql = 'SELECT * FROM users WHERE email = "'.$email.'" AND password = "'.$password.'"';
        try {
            $responseData = $this->connectDB->query($sql);
            if(mysqli_num_rows($responseData) > 0) {
                //Verify success (Xac minh thanh cong)
                return true;
            }
            return false;
        } catch (\Exception $e) {
            return false;
        }       
    }

    public function verifyEmail($email)
    {
        $sql = 'SELECT * FROM users WHERE email = "'.$email.'" AND password="'.$email.'"';
        try {
            $responseData = $this->connectDB->query($sql);
            if(mysqli_num_rows($responseData) > 0) {
                //Verify success (Xac minh thanh cong)
                return true;
            }
            return false;
        } catch (\Exception $e) {
            return false;
        }       
    }

    public function store($email, $password)
    {
        $sql = 'INSERT INTO users (email, password, total_file, total_size, total_dowload) 
        VALUES("'.$email.'", "'.$password.'", 0, 0, 0)';
        try {
            $responseData = $this->connectDB->query($sql);
                return $responseData;
        } catch (\Exception $e) {
            return false;
        }       
    }
}