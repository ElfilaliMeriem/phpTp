<?php
$id=$_GET["id"];
session_start();
$_SESSION["id"]=$id;
try{
    $db=new PDO("mysql:host=localhost;dbname=store_db","root","2011");
    if(isset($_POST["btn"])){
        $id=$_SESSION["id"];
        $nom=$_POST["nom"];
        $cat=$_POST["cat"];
        if($_FILES["img"]["name"]===""){
            $nomFile=$_SESSION["img"];
        }else{
            $nomFile="image/".$_FILES["img"]["name"];
            $r=move_uploaded_file($_FILES["img"]["tmp_name"],$nomFile);
        }
        $t=$db->prepare("update produits set nom=?, photo=?, categorie_id=? where id=?");
        $t->execute([$nom,$nomFile,$cat,$id]);
        header("location:afficher.php");
    }
    $x=$db->prepare("select p.*, c.titre from produits as p inner join categories as c on p.categorie_id=c.id where p.id=?");
    $x->execute([$id]);
    $tab = $x->fetch();
    $_SESSION["img"]=$tab[2];
    $y=$db->prepare("select * from categories ");
    $y->execute();
    $tabl = $y->fetchAll();
}catch(PDOException $e){
    echo "Error".$e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST" enctype="multipart/form-data">
        Nom : <input type="text" name="nom" value="<?= $tab[1] ?>"><br></br>
        categories : <select name="cat">
            <?php foreach($tabl as $t):?>
            <option value="<?= $t[0]?>" <?= ($t[1] === $tab[4])?'selected':'' ?>><?= $t[1]?></option>
            <?php endforeach;?>
        </select><br></br>
        Nouvelle image : <input type="file" name="img"><br></br>
        <input type="submit" value="ajouter" name="btn">
    </form>
</body>
</html>