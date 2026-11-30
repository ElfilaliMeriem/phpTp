<?php
try{
$id = $_GET["id"];
$db=new PDO("mysql:host=localhost;dbname=store_db","root","2011");
$x=$db->prepare("delete from produits where id=?");
$x->execute([$id]);
header("location:afficher.php");
}catch(PDOException $e){
    echo "Error".$e->getMessage();
}
?>