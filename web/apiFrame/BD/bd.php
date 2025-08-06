<?php
$pdo = null;
$host = "localhost";
$user = "root";
$password = "";
$dbname = "clientesdb";


function conectar(){
     try{
        $GLOBALS ['pdo'] = new PDO("mysql:host=127.0.0.1;port=3307;dbname=".$GLOBALS['dbname'], $GLOBALS['user'], $GLOBALS['password']);
        $GLOBALS['pdo']->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
     }catch(PDOException $e){
       print "error: no se pudo conectar a BD: " ;
       print "\nError: " . $e."<br/>";
       die();
     }
}
function desconectar(){
    $GLOBALS['pdo'] = null;
}
function metGet($query){
    try{
        conectar();
        $stmt = $GLOBALS['pdo']->prepare($query);
        $stmt->setFetchMode(PDO::FETCH_ASSOC);
        $stmt->execute();
        desconectar();
        return $stmt;
    }catch(PDOException $e){
        die("error".$e);
    }
}
function metPost($query,$queryAutoIncrement){
    try{
        conectar();
        $stmt = $GLOBALS['pdo']->prepare($query);
        $stmt->execute();
        $idAutoIncrement = metGet($queryAutoIncrement)->fetch(PDO::FETCH_ASSOC);
        $resultado= array_merge($idAutoIncrement,$_POST);
        $stmt->closeCursor();
        desconectar();
        return $resultado;
    }catch(PDOException $e){
        die("error".$e);
    }
}
function metPut($query){
    try{
        conectar();
        $stmt = $GLOBALS['pdo']->prepare($query);
        $stmt->execute();
        $resultado=array_merge($_GET,$_POST);
        $stmt->closeCursor();
        desconectar();
        return $resultado;
    }catch(PDOException $e){
        die("error".$e);
    }
}
function metDelete($query){
    try{
        conectar();
        $stmt = $GLOBALS['pdo']->prepare($query);
        $stmt->execute();
        $stmt->closeCursor();
        desconectar();
        return $_GET['id'];
    }catch(PDOException $e){
        die("error".$e);
    }
}

?>