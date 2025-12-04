<?php
class calcula {
    private $num1=0;
    private $num2=0;
    //propiedades

    public function setnum1($n1) {
        $this->num1 = $n1;
    }
    public function setnum2($n2) {
        $this->num2 = $n2;
    }
    public function getnum1() {
        return $this->num1;
    }
    public function getnum2() {
        return $this->num2;
    }
    //métodos
    public function sumar() {
        $res=$this->num1 + $this->num2;
        return $res;
    }
}