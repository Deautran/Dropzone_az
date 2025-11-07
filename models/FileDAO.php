<?php

include 'ConnectDB.php';
include 'models/File.php';

class FileDAO
{
    private $connectDB;
    public function __construct()
    {
        $con = new ConnectDB();
        $this->connectDB = $con->connector();
    }

    public function findUserUsingEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = '".$email."'";
        try {
            $result = $this->connectDB->query($sql);
            $userID = 0;
            while($data = mysqli_fetch_assoc($result)) {
                $userID = $data['id'];
            }
            return $userID;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function store($fileName, $fileSize, $userId)
    {
        $sql = "INSERT INTO files(file_name, size, user_id)
        VALUES('".$fileName."', '".$fileSize."', '".$userId."')";
        try {
            return $this->connectDB->query($sql);
        } catch (\Exception $e) {
            return null;
        }
    }

    public function list($userId) 
    {
        $sql = "SELECT * FROM files WHERE user_id = '".$userId."'";
        try {
            $result = $this->connectDB->query($sql);
            $files = [];
            while ($data = mysqli_fetch_assoc($result)) {
                $file = new File();
                $file->setId($data['id']);
                $file->setFileName($data['file_name']);
                $file->setSize($data['size']);
                $file->setUserId($data['user_id']);
                $files [] = $file;
            }
            return $files;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function find($fileId)
    {
        $sql = "SELECT * FROM files WHERE id = '".$fileId."' limit 0, 1";
        try {
            $result = $this->connectDB->query($sql);
            $data = mysqli_fetch_assoc($result);
            $file = new File();
            $file->setId($data['id']);
            $file->setFileName($data['file_name']);
            $file->setSize($data['size']);
            $file->setUserId($data['user_id']);
            return $file;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function destroy($fileId)
    {
        $sql = "DELETE FROM files WHERE id = '".$fileId."'";
        try {
            return $this->connectDB->query($sql);
        } catch (\Exception $e) {
            return null;
        }
    }
}