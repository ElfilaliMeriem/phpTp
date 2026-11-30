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
            $x = $db->prepare("select p.*,c.titre from produits as p inner join categories as c on p.categorie_id=c.id where p.id=?");
            $x->execute([$id]);
            $tab = $x->fetch();
            $y = $db->prepare("select * from categories");
            $y->execute();
            $tabl = $y->fetchAll();
            if(isset($_POST["btn"])){
                $nom = $_POST["nom"] ;
                $cat = $_POST["cat"];
                $photo = "photo/".$_FILES["file"]["name"];
                $r= move_uploaded_file($_FILES["file"]["tmp_name"],$photo );
            $db= new PDO("mysql:host=localhost;dbname=store_db","root","2011");
            $x = $db->prepare("update produits set nom=?,photo=?,categorie_id=? where p.id =?");
            $x->execute([$nom,$photo ,$cat ,$id]);
            header("location:afficher.php");
        }  
        }catch(PDOException $e){
            echo "error". $e->getMessage();
        }
        ?>
    <form action="modifier.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">
        Nom : <input type="text" name="nom" value="<?= $tab[1] ?>"><br>
         categorie : <select name="cat">
           <?php foreach($tabl as $c ):?>
            <option value="<?= $c[0] ?>"><?= $c[1] ?></option>
              <?php endforeach ;?>
        </select><br>
        photo : <input type="file" name="file" ?><br>
        <input type="submit" value="ajouter" name="btn">
    </form>
</body>
</html>