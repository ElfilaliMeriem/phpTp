<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="POST">
        Nom : <input type="text" name="nom"><br></br>
        Vile : <input type="text" name="vile"><br></br>
        prix_nuit : <input type="text" name="prix_nuit"><br></br>
        <input type="submit" value="enregistre" name="ajouter">
    </form>
    <?php
    require_once("conexion.php");
    if (isset($_POST["ajouter"])){
        if(!empty($_POST["nom"]) && !empty($_POST["vile"]) && !empty($_POST["prix_nuit"])){
            $nom=$_POST["nom"];
            if(preg_match("/^[a-zA-Z]+$/",$_POST["vile"]) && preg_match("/^[0-9]+$/",$_POST["prix_nuit"]))   
                {$vile=$_POST["vile"];
                $prix=$_POST["prix_nuit"];
                
        $stm=$db->prepare("insert into Hotel(nom,ville,prix_nuit) values(?,?,?)");
        $stm->execute([$nom,$vile,$prix]);
        header("location:liste_hotels.php");
                }else echo "error";
        }
    }
    ?>
</body>
</html>