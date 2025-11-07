<?php

class ConnectDB
{
    public function connector()
    {
        try{
            //Neu code o trong try bi loi thi nhay vao catch chay
            $connect = mysqli_connect(
                "localhost",
                "root",
                "",
                "dropzone_az"
            );
            if($connect){
                return $connect;
            }
            return false;
        }
        catch(\Exception $e){
            return false;
        }
    }
}