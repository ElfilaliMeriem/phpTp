<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
     try{
        $id = $_GET["id"];
            $db= new PDO("mysql:host=localhost;dbname=store_db","root","2011");
            $x = $db->prepare("delete from produits where id = ?");
            $x->execute([$id]);
            header("location:afficher.php");
        }catch(PDOException $e){
            echo "error". $e->getMessage();
        }
    ?>
</body>
</html>