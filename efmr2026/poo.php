<?php
class Commande{
    private $idCommande;
    private $client;
    private $montant;
    private $statut;
    public function __construct($id,$cl,$m,$s){
        $this->idCommande = $id;
        $this->client = $cl;
        $this->montant = $m;
        $this->statut = $s;
    }
    public function __get($name){
        return $this->$name;
    }
    public function __set($name,$val){
        if($name === "montant" && $val > 50000) throw new exception("Le montant est deplasse 50000 DH <br>");
        $this->$name=$val;
    }
    public function afficherCommande(){
        return "Commande : [".$this->idCommande."], Client : [".$this->client."], Montant : [".$this->montant."]dh, Statut : [".$this->statut."]";
    }
    public function validerCommande(){
        if(strtolower($this->statut) === "en attente") return "La Command ".$this->idCommande." est validée pour le client ".$this->client;
        else return "La Command ".$this->idCommande." ne peut pas étre validée";
    }
    public function __clone(){
        $this->idCommande="CL-".$this->idCommande;
    }
}
$c1=new Commande(1,"meriem",200,"En attente");
echo $c1->afficherCommande()."<br>";
echo $c1->validerCommande()."<br>";
echo $c1->client."<br>";
$c1->client="abdelhaq";
echo $c1->client."<br>";
echo $c1->montant."<br>";
try{
    $c1->montant=51000;
    }catch(Exception $e){
        echo "erreur".$e->getMessage();
    }
echo $c1->montant."<br>";
$c2=clone $c1;
echo "===========================================<br>";
echo $c1->afficherCommande()."<br>";
echo $c2->afficherCommande()."<br>";
$c2->idCommande=2;
echo $c2->afficherCommande()."<br>";
?>