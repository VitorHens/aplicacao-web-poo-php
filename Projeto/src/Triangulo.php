<?php 

declare(strict_types=1); 
namespace src;

class Triangulo{

    private float $lado01;
    private float $lado02;
    private float $lado03;
    
    public function getLado01(): float
    {
        return $this->lado01;
    }
    public function getLado02(): float
    {
        return $this->lado02;
    }
    public function getLado03(): float
    {
        return $this->lado03;
    }

    public function setLado01(float $novoLado01): void
    {
        if ($novoLado01 <= 0) {
            throw new \InvalidArgumentException(
                'Cada lado do triângulo deve ser positivo.'
            );
        }

        $this->lado01 = $novoLado01;
    }

    public function setLado02(float $novoLado02): void
    {
         if ($novoLado02 <= 0) {
            throw new \InvalidArgumentException(
                'Cada lado do triângulo deve ser positivo.'
            );
        }
        $this->lado02 = $novoLado02;
    }

    public function setLado03(float $novoLado03): void
    {
         if ($novoLado03 <= 0) {
            throw new \InvalidArgumentException(
                'Cada lado do triângulo deve ser positivo.'
            );
        }
        $this->lado03 = $novoLado03;
    }
    

    private function validarTriangulo(): void
    {
        $lados = [$this->lado01, $this->lado02, $this->lado03];
        sort($lados, SORT_NUMERIC);
        if ($lados[0] + $lados[1] <= $lados[2]) {
            throw new \InvalidArgumentException('Os lados informados não formam um triângulo.');
        }
    }

    public function calcularArea(): float
    {
        $this->validarTriangulo();
        $semiPeri = ($this->lado01 + $this->lado02 + $this->lado03) / 2;
        return sqrt($semiPeri * ($semiPeri - $this->lado01) * ($semiPeri - $this->lado02) * ($semiPeri - $this->lado03));

    }
    
    public function calcularPerimetro(): float
    {
        $this->validarTriangulo();

        return $this->lado01 + $this->lado02 + $this->lado03;

    }

    public function calcularTipo(): string
    {
        $this->validarTriangulo();

        if($this->lado01 == $this->lado02 and  $this->lado01 == $this->lado03){

            return "Equilátero";

        }elseif($this->lado01 == $this->lado02 or $this->lado01 == $this->lado03 or $this->lado02 == $this->lado03){

            return "Isósceles";

        } else{

            return "Escaleno";

        }


    }


}


