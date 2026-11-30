<?php
    
    require_once "connect.php";

    if ($_SERVER['REQUEST_METHOD']== "GET"){
        $numero = $_GET["numero"];
        
    $sql = "UPDATE usuarios SET nome = '$name',email = '$email' WHERE matricula = '$matricula '";

    $result = $conn->query($sql);
    
    }

    $resp = json_encode($resp);
    echo $resp;
    

?>

