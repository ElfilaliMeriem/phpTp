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
        $x=$db->prepare("select p.*, c.titre from produits as p inner join categories as c on p.categorie_id=c.id");
        $x->execute();
        $tab = $x->fetchAll();
    }catch(PDOException $e){
        echo "Error".$e->getMessage();
    }
    ?>
    <h2><a href="index.php">Ajouter</a></h2>
    <table border="1">
        <tr>
            <th>Nom</th>
            <th>categories</th>
            <th>photo</th>
            <th>Action</th>
        </tr>
        <?php foreach($tab as $v):?>
        <tr>
            <td><?= $v[1] ?></td>
            <td><?= $v[4] ?></td>
            <td><img src="<?= $v[2] ?>" width="30"></td>
            <td><a href="modifie.php?id=<?= $v[0] ?>">Modifie</a></td>
        </tr>
        <?php endforeach;?>
    </table>
    <ul>
        <?php foreach($tab as $v) :?>
        <li><a href="supprimer.php?id=<?= $v[0] ?>" onclick="return confirm('tu veut comfirmer le supprime')"><?= $v[1] ?></a></li>
        <?php endforeach;?>
    </ul>
</body>
</html>