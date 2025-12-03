<?php

class Password{
    public $longitud;
    private array $cont = [];
    public $cont_incriptada = [];

    public function __construct($longitud){
        $this->longitud = $longitud;
        $this->generarContrasena();//GENERAR AUTOMATICAMENTE LA CONTRASENA
    }


    public function generarContrasena(){
        for($i = 0; $i< $this->longitud; $i++){
            $numero = $this->generarNumero();
            $random_numero = $this->generarCaracter($numero);
            // AGREGAR NUMERO A LA LISTA
            array_push($this->cont, $random_numero);
        }
        $this->IncriptarClave();
    }
     public function generarNumero(){
        return  rand(0,3);
    }

    public function getCont(){
        return $this->cont;
    }

    public function getIncriptar(){
        return $this->cont_incriptada;
    }

    public function generarCaracter($numero){
        if($numero === 0){
            // GENERAR NUMERO MINUSCULA $numero >= 91 || $numero <= 122
            return rand(97, 122);
            
        }
        else if($numero === 1){
            // GENERAR MAYUSCULAS $numero >= 65 || $numero <= 90
            return rand(65,90 );
        }
        else{
            // generar numeros 57 a 48
            return rand(48, 57);
        }
    }

    public function mostrarLista($lista){
        foreach($lista as $c){
            echo $c . " ";
        }
        echo "<br>";
    }

    public function IncriptarClave(){
        foreach($this->cont as $valor){
            array_push($this->cont_incriptada, chr($valor));
        }
    }
    public function validar(){
        // 5 NUMEROS, 1 MINUTSCULA, 2 MAYUSCULAS
    }
}

?>