<?php 
    require_once 'config.php';

    if (!empty($_FILES['file']['name'])) {
        
        $filePath = "upload/";

        if (!file_exists($filePath)) {
           mkdir($filePath,0777,true);
        }

        $fileName = basename($_FILES['file']['name']);
        $fileNameFinal= $filePath . time() . "_" . $fileName;

        if (move_uploaded_file($_FILES['file']['tmp_name'], $fileNameFinal)) {
            $dbStmt = $dbConnection->prepare("INSERT INTO filesmanger (filename, filepath) VALUES (?, ?)");
            $dbStmt -> bind_param("ss", $fileName,$filePath);
            $dbStmt->execute();
        }
    }

    header("Location: thank.html");
    exit;


?>