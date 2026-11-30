<?php
    
    require_once "connect.php";

    if ($_SERVER['REQUEST_METHOD']== "GET"){
        $numero = $_GET["numero"];
        
        $sql = "SELECT * FROM usuarios";
        
        $result = $conn->query($sql);
    }

    $resp = json_encode($resp);
    echo $resp;
    

?>