<?php

class Auto{

public $Marca;
public $Modelo;
public $Color;
public $Motor;

public function MostrarAuto(){
    echo 'Marca: ' .$this->Marca . '<br>';
    echo 'Modelo: ' .$this->Modelo . '<br>';
    echo 'Color: ' .$this->Color . '<br>';
    echo 'Motor: <br>';
    echo 'Tipo: ' .$this->Motor->Tipo . '<br>';
    echo 'Potencia: ' .$this->Motor->Potencia . '<br>';
    echo 'Combustible: ' .$this->Motor->Combustible . '<br>';
    }

}