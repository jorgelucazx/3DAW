<?php
    
    require_once "connect.php";

    if ($_SERVER['REQUEST_METHOD']== "GET"){
        $numero = $_GET["numero"];
        
    $sql = "DELETE FROM usuarios(nome,email,matricula) VALUES ('$name','$email','$matricula')";
    
    $result = $conn->query($sql);
    }

    $resp = json_encode($resp);
    echo $resp;
    

?>

