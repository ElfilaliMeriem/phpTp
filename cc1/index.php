<?php 
$tab=[["hhjakakka","123455"],["hhjakakka","123455"]];
$x=fopen("abde.txt","w");
foreach($tab as $t){
fwrite($x,$t[0],$t[1]);
}
fwrite($x,"1234");
fclose($x);
// if(file_exists("abde.txt")){
// $x=fopen("abde.txt","a");
// fwrite($x,"\n12343567");
// fclose($x);
// }
// $x=fopen("test.txt","a");
// fwrite($x,"dfsjsklslwkwvasdmk");
// fclose($x);
// if (file_exists("abde.txt")){
//     $x=fopen("abde.txt","r");
//     echo fread($x, filesize("abde.txt")); 
//     fclose($x);
// }

?>