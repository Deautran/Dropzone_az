<?php

class File
{
    private $id;
    private $fileName;
    private $size;
    private $userId;

    public function setId($id)
    {
        $this->id = $id;
    }
    public function setFileName($fileName)
    {
        $this->fileName = $fileName;
    }
    public function setSize($size)
    {
        $this->size = $size;
    }
    public function setUserId($userId)
    {
        $this->userId = $userId;
    }

    public function getId()
    {
        return $this->id;
    }
    public function getFileName()
    {
        return $this->fileName;
    }
    public function getSize()
    {
        return $this->size;
    }
    public function getUserId()
    {
        return $this->userId;
    }
}