<?php
    require_once "config.php";

    //isset to check if the id is present and not null and store it in superglobal array get
   if (isset($_GET['id'])) {

        $id = (int)$_GET['id'];

        $fileRecall = "SELECT filepath FROM filesmanger WHERE id=$id";
        $fileRecallConc = $dbConnection->query($fileRecall);
        //query returns data as object , the use of fetch_assoc is to return the data record by record
        $fileResults = $fileRecallConc-> fetch_assoc();
        
        if ($fileResults && file_exists($fileResults['filepath'])) {
            unlink($fileResults['filepath']);
        }
        
        $deleteStmt = $dbConnection->prepare ("DELETE FROM filesmanger WHERE id=? ");
        $deleteStmt -> bind_param("i", $id);
        $deleteStmt-> execute();

   }
header("Location: thank.php");
exit();
?>