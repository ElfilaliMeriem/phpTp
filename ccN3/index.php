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
            $db= new PDO("mysql:host=localhost;dbname=store_db","root","2011");
            $x = $db->prepare("select * from categories");
            $x->execute();
            $tab = $x->fetchAll();
        }catch(PDOException $e){
            echo "error". $e->getMessage();
        }
        try{
            if(isset($_POST["btn"])){
                $nom = $_POST["nom"] ;
                $cat = $_POST["cat"];
                $photo = "photo/".$_FILES["file"]["name"];
                $r= move_uploaded_file($_FILES["file"]["tmp_name"],$photo );
            $db= new PDO("mysql:host=localhost;dbname=store_db","root","2011");
            $x = $db->prepare("insert into produits(nom,photo,categorie_id) values(?,?,?)");
            $x->execute([$nom,$photo ,$cat]);
            header("location:afficher.php");
        }  
        }catch(PDOException $e){
            echo "error". $e->getMessage();
        }?>
    <form action="index.php" method="POST" enctype="multipart/form-data">
        Nom : <input type="text" name="nom"><br>
        categorie : <select name="cat" >
        <?php foreach($tab as $v ):?>
            <option value="<?= $v[0] ?>"><?= $v[1] ?></option>
            <?php endforeach ;?>
        </select><br>
        photo : <input type="file" name="file" ><br>
        <input type="submit" value="ajouter" name="btn">
    </form>
</body>
</html>