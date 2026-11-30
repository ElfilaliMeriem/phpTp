<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    require_once("conexion.php");
    $statut = ["Disponible","complet","fermé","En maintenance"];
    if(isset($_POST["mdf"])){
        $s=$_POST["statut"];
        $id=$_GET["id"];
        $x=$db->prepare("update Hotel set statut=? where id_hotel=?" );
        $x->execute([$s,$id]);
        setcookie("dernier_hotel",$id,time()+60*60*24*7);
        $_COOKIE["dernier_hotel"] = $id;
        }
    $stm=$db->prepare("select * from Hotel");
    $stm->execute();
    $tab=$stm->fetchAll();
    ?>
    
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Ville</th>
            <th>Prix/Nuit</th>
            <th>Statut</th>
        </tr>
        <?php foreach($tab as $t):?>
        <tr>
            <td><?= $t[0] ?></td>
            <td><?= $t[1] ?></td>
            <td><?= $t[2] ?></td>
            <td><?= $t[3] ?></td>
            <td><form action="?id=<?= $t[0]?>" method="POST">
            <select name="statut">
            <?php foreach($statut as $s):?>
            <option <?= ($s===$t[4])? "selected" :"" ?>><?= $s ?></option>
            <?php endforeach;?>
            </select> <input type="submit" value="Modifie" name="mdf"></form></td>
        </tr>
        <?php endforeach;?>
    </table>
    <?php if(isset($_COOKIE["dernier_hotel"])):?>
    <p>Dernier hotel modifié: <?= $_COOKIE["dernier_hotel"] ?></p>
    <?php else :?>
    <p>Aucune modification récente.</p>
    <?php endif;?>
</body>
</html>