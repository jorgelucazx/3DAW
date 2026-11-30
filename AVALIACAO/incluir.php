<?php
    
    require_once "connect.php";

    if ($_SERVER['REQUEST_METHOD']== "GET"){
        $numero = $_GET["numero"];
        
    $sql = "INSERT INTO usuarios(nome,email,matricula) VALUES ('$name','$email','$matricula')";
    
    $result = $conn->query($sql);
    }

    $resp = json_encode($resp);
    echo $resp;
    

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script>

        function AlugarCama() {
            let num = document.getElementById("numero").value;

             let xmlhttp = new XMLHttpRequest;
             xmlhttp.onreadystatechange = function(){
                if(this.readyState == 4 && this.status == 200){
                    console.log("Resposta Enviad : "+ this.responseText);
                }
                else if(this.readyState < 4){
                    console.log("Resposta" + this.responseText);
                }
             }

             xmlhttp.open("GET", "url");
             xmlhttp.send();

        }


    </script>
</head>
<body>
    <h1><center> Incluir a Cama</center></h1>

    <form action="incluir.php" method="GET">
        <table>
            <tr>
                <td>
                    Numero da Cama : <input type="text" id="numero">
                </td>
                    
                 <input type="button" value="cadastrar" onlcick="AlugarCama()">
            </tr>
        </table>
    </form>
    
</body>
</html>