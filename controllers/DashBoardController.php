<?php

include 'models/FileDAO.php';

class DashBoardController
{
    const MAX_FILE_SIZE =2097152;
    public function uploadFile($file)
    {
        $email = $_SESSION['user_login_email'];
        //lay thong tin cua user dang login
        if ($file['type'] !="application/zip" && $file['type'] !="application/x-zip-compressed"){
            return[
                "status"=> 204,
                "message"=>".zip ファイルを選択してください "
            ];
        }
        //kiem tra dung luong cua file <= 2mb
        if ($file['size'] > self::MAX_FILE_SIZE){
            return[
                "status"=> 204,
                "message"=>"ファイルサイズ > 2mb "
            ];
        }
        $fileName = date('ymdhis') . "_". $file['name'];
        //lay ten nguoi dung lam ten thu muc kuu tru file
        $username = explode('@',$email)[0];
        //thu muc luu file
        $path = 'views/uploads/' . $username . '/' . $file['name'];
        try{
            if(!is_dir('views/uploads/' . $username)){
                mkdir('views/uploads/' . $username);
            }
            //tien hanh upload file
            move_uploaded_file($file['tmp_name'],$path);
            // Lay user_id
            $fileDAO = new FileDAO();
            // Luu thong tin flie vao CSDL
            $userId = $fileDAO->findUserUsingEmail($email); 
            $saveToDB = $fileDAO->store($fileName, $file['size'], $userId);
            if ($saveToDB) {
                header("Location: index.php?page=dashboard");
                return true;
            } else {
                return [
                    "status" => 500,
                    "message" => "Internal server errors!"
                ];
            }
        }catch(\Exception $e){
            return[
                "status"=> 500,
                "message"=> $e
            ];

        }

    } 

    public function files()
    {
        $fileDAO = new FileDAO();
        $userId = $fileDAO->findUserUsingEmail($_SESSION['user_login_email']);
        $files = $fileDAO->list($userId);
        return $files;
    }

    public function downloadFile($fileId)
    {
        $fileDAO = new FileDAO();
        $file = $fileDAO->find($fileId);
        $filePath = 'views/uploads/' . 
            explode('@', $_SESSION['user_login_email'])[0]
            . '/' . $file->getFileName();
        if (!file_exists($filePath)) {
            echo "File not found";
           // die;
        }
        header('Content-Description: File Transfer');				
        header('Content-Type: application/zip');				
        header('Content-Disposition: attachment; filename="' . $file->getFileName() . '"');				
        header('Expires: 0');				
        header('Cache-Control: must-revalidate');				
        header('Pragma: public');				
        header('Content-Length: ' . filesize($filePath));				
        readfile($filePath);				
        exit;				
    }

    public function deleteFile($fileId)
    {
        $fileDAO = new FileDAO();
        $file = $fileDAO->find($fileId);
        $filePath = 'views/uploads/' . 
            explode('@', $_SESSION['user_login_email'])[0]
            . '/' . $file->getFileName();
        if (!file_exists($filePath)) {
            echo "File not found";
        }
        $fileDAO->destroy($fileId);
        // xoa file theo duong dan
        unlink($filePath);
        header("Location: index.php?page=dashboard");				
        return true;
    }
}