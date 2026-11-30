<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    session_start();
    $i=0;
    $_SESSION["id"]=$i;
    if(isset($_POST["btn"])){
        $i++;
        $nom=$_POST["nn"];
        $prenom=$_POST["pr"];
        $age=$_POST["age"];
        $x=fopen("test.txt","a");
        fwrite($x,$nom.", ".$prenom.", ".$age."\n");
        fclose($x);

    }

    ?>
    <form action="" method="POST">
        Nom : <input type="text" name="nn"><br>
        Prenom : <input type="text" name="pr"><br>
        Age : <input type="number" name="age"><br>
        <input type="submit" value="ajouter" name="btn">
    </form>
</body>
</html>