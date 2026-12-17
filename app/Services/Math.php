<?php

namespace App\Services;

class Math
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function min(...$liste){
        $result = Null;
        foreach ($liste as $value) {
            if($value < $result){
                $result = $value;
            }
        }
        return $result;
    }

    public static function max(...$liste){
        $result = Null;
        foreach ($liste as $value) {
            if($value > $result){
                $result = $value;
            }
        }
        return $result;
    }

    public static function addition($a,$b){
        return $a + $b;
    }

    public static function soustraction($a,$b){
        return $a - $b;
    }

    public static function multiplication($a,$b){
        return $a * $b  ;
    }

    public static function division($a,$b){
        if ($b != 0){
            return $a / $b;
        }else{
            printf("le dividende doit etre suppérieur à 0");
            return 0;
        }
    }

    public static function carre($a){
        return $a**2;
    }

    public static function factoriel($a){
        if($a <= 1){
            return 1;
        }
        return $a*self::factoriel($a-1);
    }

    public static function moyenne($a,$b){
        $result = self::addition($a,$b)/2 ;
        return $result;
    }

    public static function pgcd($a,$b){
        while ($b != 0) {
            $temp = $b;
            $b = $a % $b;
            $a = $temp;
        }
        return $a;
        
    }

    public static function ppcm($a,$b){
        if ($a == 0 || $b == 0) {
            return 0 ;
        }
        return abs($a*$b)/self::pgcd($a,$b);
    }

    public static function nombre_premier($n){
        if ($n <= 1)return false;
        if ($n <= 3)return true;
        if ($n % 2 == 0 || $n % 3 == 0)return false;
        for ($i=5; $i * $i <= $n ; $i+=6) { 
            if($n % $i == 0|| $n % ($n +2) == 0){
                return false;
            }
        }
        return true;
    }    

    public static function puissance($n,$p){
        $result = $n;
        for ($i = 1 ; $i <= $p ; $i ++ ){
            $result = $n * $n ;
        }
        return $result;
    }

    public static function arrangement($n,$p){
       if ($p > $n || $p < 0) return 0 ;
       return self::factoriel($n)/self::factoriel($n-$p);
    }

    public static function combinaison($n,$p){
       self::arrangement($n,$p)/self::factoriel($p);
    }

}

$result = Math::max(8,10);
echo($result);