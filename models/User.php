<?php

class User
{
    private $id;
    private $email;
    private $password;
    private $totalFile;
    private $totalSize;
    private $totalDownload;

    public function setId($id)
    {
        $this->id = $id;
    }
    public function setEmail($email)
    {
        $this->email = $email;
    }
    public function setPassword($password)
    {
        $this->password = $password;
    }
    public function setTotalFile($totalFile)
    {
        $this->totalFile = $totalFile;
    }public function setTotalSize($totalSize)
    {
        $this->totalSize = $totalSize;
    }public function setTotalDownload($totalDownload)
    {
        $this->totalDownload = $totalDownload;
    }
    public function getId()
    {
        return $this->id;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function getPassword()
    {
        return $this->password;
    }
    public function getTotalFile()
    {
        return $this->totalFile;
    }
    public function getTotalSize()
    {
        return $this->totalSize;
    }
    public function getTotalDownload()
    {
        return $this->totalDownload;
    }
}