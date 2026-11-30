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
        $db=new PDO("mysql:host=localhost;dbname=store_db","root","2011");
        $stm=$db->prepare("select * from categories");
        $stm->execute();
        $tab = $stm->fetchAll();
        if(isset($_POST["btn"])){
            $nom = $_POST["nom"];
            $cat = $_POST["cat"];
            $nomFile="image/".$_FILES["img"]["name"];
            $x=move_uploaded_file($_FILES["img"]["tmp_name"],$nomFile);
            $y=$db->prepare("insert into produits(nom,photo,categorie_id) values(?,?,?)");
            $y->execute([$nom,$nomFile,$cat]);
            header("location:afficher.php");
        }
    }catch(PDOException $e){
        echo "Error".$e->getMessage();
    }
    ?>
    <form action="" method="POST" enctype="multipart/form-data">
    Nom : <input type="text" name="nom"><br></br>
    categories : <select name="cat">
        <?php foreach($tab as $t):?>
        <option value="<?= $t[0]?>"><?= $t[1]?></option>
        <?php endforeach;?>
    </select><br></br>
    Photo : <input type="file" name="img"><br></br>
    <input type="submit" value="ajouter" name="btn">
    </form>
</body>
</html>