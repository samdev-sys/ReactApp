<?php
include"apiFrame/BD/bd.php";

header("Access-Control-Allow-Origin: *");

if($_SERVER ['REQUEST_METHOD']=='GET'){
    if(isset ($_GET['id'])){
        $query="SELECT *FROM clientes WHERE id=".$_GET['id'];
        $resultado=metGet($query);
        echo json_encode($resultado ->fetch(PDO::FETCH_ASSOC));
    }else{
        $query="SELECT *FROM clientes";
        $resultado=metGet($query);
        echo json_encode($resultado->fetchAll());
    }
    header("HTTP/1.1 200 OK");
    exit();
}

if (isset($_POST['METHOD'])&&$_POST['METHOD']==='POST'){
    unset($_POST['METHOD']);
    $documento=$_POST['documento'];
    $nombre=$_POST['nombre'];
    $query="INSERT INTO clientes (documento, nombre) VALUES ('$documento', '$nombre')";
    $queryAutoIncrement="SELECT MAX(id)  as id from clientes";
    $resultado=metPost($query,$queryAutoIncrement);
    echo json_encode($resultado);
    header("HTTP/1.1 200 OK");
    exit();
}

if (isset($_POST['METHOD'])&&$_POST['METHOD']==='PUT'){
    unset($_POST['METHOD']);
    $id=$_GET['id'];
    $documento=$_POST['documento'];
    $nombre=$_POST['nombre'];
    $query="UPDATE clientes SET documento='$documento', nombre='$nombre' WHERE id=$id";
    $resultado=metPut($query);
    echo json_encode($resultado);
    header("HTTP/1.1 200 OK");
    exit();
}

if (isset($_POST['METHOD'])&&$_POST['METHOD']=='DELETE'){
    unset($_POST['METHOD']);
    $id=$_GET['id'];
    $query="DELETE FROM clientes WHERE id=$id";
    $resultado=metDelete($query);
    echo json_encode($resultado);
    header("HTTP/1.1 200 OK");
    exit();
}
header("HTTP/1.1 400 Bad Request");
?>