<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $data=[];
    if(file_exists("test.txt")){
        $x=fopen("test.txt","r");
        while(!feof($x)){
            if (($d = fgets($x))===false) break;
            $tab = explode(", ",$d);
            array_push($data,$tab);
        }
    fclose($x);
    }
    
    ?>
    <table border="1">
        <tr>
            <th>Nom</th>
            <th>Prenom</th>
            <th>Age</th>
            <th>Action</th>
        </tr>
        <?php
        foreach($data as $v):?>
        <tr>
            <td><?=$v[0]?></td>
            <td><?=$v[1]?></td>
            <td><?=$v[2]?></td>
            <td><a href="supprimer.php?nom=<?= $v[0]?>">supprimer</a></td>
        </tr>
        <?php
        endforeach ;?>
    </table>

</body>
</html>