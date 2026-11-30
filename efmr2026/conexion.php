<?php
try{
    $db=new PDO("mysql:host=localhost;dbname=HotelSys","root","2011");
}catch(PDOException $e){
    echo "error".$e->getMessage();
}
?>