<?php
class Voiture
{
    private $couleur;
    private $nbPorte;
    private $marque;
    private $reservoir;
    private $kilometrage;
    private $essence;
    private $phare;

    public function Roule($km)
    {
        $consommation = $km * 0.05;
        if ($this->essence >= $consommation) {
            $this->kilometrage += $km;
            $this->essence -= $consommation;
            echo "La voiture a roulé {$km} km.<br>";
        } else {
            echo "Pas assez d'essence pour rouler {$km} km.<br>";
        }
    }

    public function station_essence() {
        $this->essence = $this->reservoir;
        echo "Plein effectué.<br>";
    }

    public function allumerPhares()
    {
        $this->phare = true;
        echo "Phares allumés.<br>";
    }

    public function eteindrePhares(): void
    {
        $this->phare = false;
        echo "Phares éteints.<br>";
    }

    public function tableau_de_bord() {
        echo "<h3>Tableau de bord</h3>";
        echo "Kilométrage : {$this->kilometrage} km<br>";
        echo "Essence : {$this->essence} L / {$this->reservoir} L<br>";
        echo "Phares : " . ($this->phare ? "Allumés" : "Éteints") . "<br>";
    }

    public function __construct($couleur, $nbPorte, $marque, $reservoir)
    {
        $this->couleur = $couleur;
        $this->nbPorte = $nbPorte;
        $this->marque = $marque;
        $this->reservoir = $reservoir;
        $this->essence = $reservoir;
    }

    public function getMarque(){
        return $this->marque;
    }

    public function setMarque($marque) {
        $this -> marque = $marque;
    }

    public function getNbPorte(){
        return $this->nbPorte;
    }

    public function setNbPorte($nbPorte) {
        $this -> nbPorte = $nbPorte;
    }

    public function getCouleur(){
        return $this->couleur;
    }

    public function setCouleur($couleur) {
        $this -> couleur = $couleur;
    }

    public function getReservoir(){
        return $this ->reservoir;
    }

    public function setReservoir($reservoir) {
        $this ->reservoir = $reservoir;
    }

}