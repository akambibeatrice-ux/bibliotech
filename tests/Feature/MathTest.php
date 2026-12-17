<?php 
use App\Services\Math;
test('addition de deux nombres', function () {
    $a = 5;
    $b = 7;
    $resultat_attendu = 12;
    $result=Math::addition($a, $b);
    $this->assertEquals($resultat_attendu, $result);
});
test('soustraction de deux nombres negatifs ', function () {
    $a = -5;
    $b = -3;
    $resultat_attendu = -2;
    $result=Math::soustraction($a,$b);
    $this->assertEquals($resultat_attendu, $result);
});
test('Multiplication  de deux valeurs positives ', function () {
    $a = 5;
    $b = 3;
    $resultat_attendu = 15;
    $result=Math::multiplication($a,$b);
    $this->assertEquals($resultat_attendu, $result);
});
test('Multiplication  de plusieurs valeurs positives', function () {
    $a = 5;
    $b = 3;
    $c =1;
    $resultat_attendu = 15;
    $result=Math::multiplication($a,$b,$c);
    $this->assertEquals($resultat_attendu, $result);
});
test('Multiplication  de deux valeurs negatives', function () {
    $a = -5;
    $b = -3;
    $resultat_attendu = 15;
    $result=Math::multiplication($a,$b);
    $this->assertEquals($resultat_attendu, $result);
});
test('Multiplication  par zero', function () {
    $a = -5;
    $b = 0;
    ;
    $resultat_attendu = 0;
    $result=Math::multiplication($a,$b);
    $this->assertEquals($resultat_attendu, $result);
});
test('Division par zero', function () {
    $a = -5;
    $b = 0;
    ;
    $resultat_attendu = 0;
    $result=Math::division($a,$b);
    $this->assertEquals($resultat_attendu, $result);
});
test('Le carre d\'un nombre positf', function () {
    $a = 5;
    $resultat_attendu =25;
    $result=Math::carre($a);
    $this->assertEquals($resultat_attendu, $result);
});
test('carre d\'une racine carre ', function (int $a, int $resultat_attendu) {
    $a =sqrt(5);
    $resultat_attendu = 5;
    $result=Math::carre($a);
    $this->assertEquals($resultat_attendu, $result);
})->whith ([
    "Le carre d\'un nombre positf" => [5, 25],
    "Le carre d\'une racine carre " => [sqrt(5), 5]
]);
test('modulo de deux nombres', function () {
    $a = 10;
    $b = 3;
    $resultat_attendu = 1;
    $result=Math::modulo($a,$b);
    $this->assertEquals($resultat_attendu, $result);
});


