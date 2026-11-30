<?php
$nom=$_GET["nom"];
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
    foreach($data as $v){
        if($v[0] === $nom){
            $y=array_search($v,$data);
            array_splice($data, $y,1);
        }
    }
    $f=fopen("test.txt","w");
    foreach($data as $t){
        fwrite($f,$t[0].", ".$t[1].", ".$t[2]);
    }
    fclose($f);
    header("location:afficher.php");

?>